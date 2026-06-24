<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Notification;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\PaymentService;
use App\Services\ShippingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function __construct(private ShippingService $shipping) {}

    public function index()
    {
        $items = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->get()
            ->filter(fn ($i) => $i->product !== null);

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        $subtotal    = $items->sum(fn ($i) => $i->lineTotal());
        $totalWeight = (int) $items->sum(fn ($i) => ($i->product->weight_gram ?? 250) * $i->quantity);
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $methods = [
            'midtrans'      => 'Midtrans (Kartu / VA / e-Wallet)',
            'doku'          => 'DOKU',
            'qris'          => 'QRIS',
            'bank_transfer' => 'Transfer Bank Manual',
        ];

        $provinces          = $this->shipping->isConfigured() ? $this->shipping->provinces() : [];
        $shippingConfigured = $this->shipping->isConfigured();

        return view('checkout.index', compact(
            'items', 'subtotal', 'totalWeight', 'user', 'methods',
            'provinces', 'shippingConfigured',
        ));
    }

    public function place(Request $request, PaymentService $payments)
    {
        $data = $request->validate([
            'customer_name'       => ['required', 'string', 'max:120'],
            'customer_phone'      => ['required', 'string', 'max:20'],
            'shipping_address'    => ['required', 'string'],
            'shipping_courier'    => ['required', 'string', 'max:120'],
            'shipping_cost'       => ['required', 'integer', 'min:0'],
            'payment_method'      => ['required', 'in:midtrans,doku,qris,bank_transfer'],
        ]);

        $items = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->get()
            ->filter(fn ($i) => $i->product !== null);

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        $shippingCost = (int) $data['shipping_cost'];
        $subtotal = $items->sum(fn ($i) => $i->lineTotal());
        $total = $subtotal + $shippingCost;

        $order = DB::transaction(function () use ($data, $items, $subtotal, $shippingCost, $total, $payments) {
            $order = Order::create([
                'order_number' => 'RR-'.now()->format('Ymd').'-'.Str::upper(Str::random(5)),
                'user_id' => Auth::id(),
                'customer_name' => $data['customer_name'],
                'customer_phone' => $data['customer_phone'],
                'shipping_address' => $data['shipping_address'],
                'shipping_courier' => $data['shipping_courier'],
                'shipping_cost' => $shippingCost,
                'subtotal' => $subtotal,
                'total_amount' => $total,
                'payment_method' => $data['payment_method'],
                'payment_status' => 'pending',
                'order_status' => 'pending',
            ]);

            foreach ($items as $i) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $i->product_id,
                    'product_name' => $i->product->name,
                    'quantity' => $i->quantity,
                    'unit_price' => $i->product->price,
                    'subtotal' => $i->lineTotal(),
                ]);
                // Kurangi stok
                $i->product->decrement('stock', $i->quantity);
            }

            // Inisiasi pembayaran & simpan instruksi
            $payload = $payments->initiate($order);
            $order->update([
                'payment_payload' => json_encode($payload),
                'payment_ref' => $payload['snap_token'] ?? $payload['payment_code'] ?? null,
            ]);

            // Kosongkan keranjang
            CartItem::where('user_id', Auth::id())->delete();

            // Notifikasi
            Notification::send(
                Auth::id(),
                'Pesanan dibuat: '.$order->order_number,
                'Selesaikan pembayaran untuk memproses pesanan Anda.',
                route('orders.show', $order),
                '🧾'
            );

            return $order;
        });

        return redirect()->route('payment.show', $order)->with('ok', 'Pesanan dibuat. Silakan selesaikan pembayaran.');
    }
}
