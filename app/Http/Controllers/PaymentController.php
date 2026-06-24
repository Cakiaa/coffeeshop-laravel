<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Order;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function show(Order $order, PaymentService $payments)
    {
        $this->authorizeOrder($order);

        $payload = $order->decodedPayload();
        $simulation = $payments->isSimulation();

        return view('payment.show', compact('order', 'payload', 'simulation'));
    }

    /**
     * Konfirmasi pembayaran simulasi ("Saya sudah bayar").
     * Pada produksi, status berubah melalui webhook gateway, bukan tombol ini.
     */
    public function confirm(Order $order, PaymentService $payments)
    {
        $this->authorizeOrder($order);

        if ($order->payment_status === 'pending') {
            $payments->markPaid($order, $order->payment_ref);

            Notification::send(
                $order->user_id,
                'Pembayaran diterima ✅',
                'Pesanan '.$order->order_number.' sedang kami proses.',
                route('orders.show', $order),
                '✅'
            );
        }

        return redirect()->route('orders.show', $order)->with('ok', 'Pembayaran dikonfirmasi. Terima kasih!');
    }

    /**
     * Endpoint webhook gateway (Midtrans/DOKU). Dikecualikan dari CSRF.
     * Catatan: implementasi nyata WAJIB memverifikasi signature dari gateway
     * sebelum mengubah status order.
     */
    public function webhook(Request $request, string $provider, PaymentService $payments)
    {
        $orderNumber = $request->input('order_id')
            ?? $request->input('order_number')
            ?? $request->input('invoice');

        $status = $request->input('transaction_status')
            ?? $request->input('status')
            ?? 'settlement';

        $order = Order::where('order_number', $orderNumber)->first();
        if (! $order) {
            return response()->json(['message' => 'order not found'], 404);
        }

        // TODO produksi: verifikasi signature_key sesuai dokumentasi $provider.

        if (in_array($status, ['settlement', 'capture', 'paid', 'success'], true)) {
            $payments->markPaid($order, $request->input('transaction_id'));
            Notification::send($order->user_id, 'Pembayaran diterima ✅',
                'Pesanan '.$order->order_number.' sedang diproses.', route('orders.show', $order), '✅');
        } elseif (in_array($status, ['expire', 'expired'], true)) {
            $order->update(['payment_status' => 'expired']);
        } elseif (in_array($status, ['deny', 'cancel', 'failure', 'failed'], true)) {
            $order->update(['payment_status' => 'failed']);
        }

        return response()->json(['message' => 'ok']);
    }

    protected function authorizeOrder(Order $order): void
    {
        abort_unless($order->user_id === Auth::id() || Auth::user()->isAdmin(), 403);
    }
}
