<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * PaymentService
 *
 * Membungkus integrasi beberapa payment gateway:
 *  - Midtrans (Snap)
 *  - DOKU
 *  - QRIS
 *  - Transfer Bank manual
 *
 * Jika kredensial gateway belum diisi ATAU PAYMENT_SIMULATION=true, service
 * mengembalikan instruksi pembayaran tersimulasi sehingga seluruh alur checkout
 * tetap dapat diuji tanpa kredensial produksi. Ganti bagian "real" dengan
 * pemanggilan SDK resmi saat sudah punya kunci API.
 */
class PaymentService
{
    public function isSimulation(): bool
    {
        return (bool) config('services.payment.simulation', true);
    }

    /**
     * Inisiasi pembayaran untuk sebuah order sesuai metode terpilih.
     * Mengembalikan array instruksi yang disimpan ke order->payment_payload.
     */
    public function initiate(Order $order): array
    {
        return match ($order->payment_method) {
            'midtrans' => $this->midtrans($order),
            'doku' => $this->doku($order),
            'qris' => $this->qris($order),
            'bank_transfer' => $this->bankTransfer($order),
            default => $this->bankTransfer($order),
        };
    }

    // ---------------- Midtrans ----------------
    protected function midtrans(Order $order): array
    {
        $serverKey = config('services.midtrans.server_key');

        if ($this->isSimulation() || empty($serverKey)) {
            return [
                'method' => 'midtrans',
                'mode' => 'simulation',
                'instruction' => 'Pembayaran via Midtrans Snap (mode simulasi). Pada produksi, tombol "Bayar" akan membuka popup Snap.',
                'snap_token' => 'SIM-'.Str::upper(Str::random(12)),
                'va_number' => '8808'.random_int(10000000, 99999999),
                'bank' => 'BCA',
            ];
        }

        // --- Implementasi nyata (Midtrans Snap API) ---
        $base = config('services.midtrans.is_production')
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->post($base, [
                'transaction_details' => [
                    'order_id' => $order->order_number,
                    'gross_amount' => (int) $order->total_amount,
                ],
                'customer_details' => [
                    'first_name' => $order->customer_name,
                    'phone' => $order->customer_phone,
                ],
            ]);

        $data = $response->json();

        return [
            'method' => 'midtrans',
            'mode' => 'live',
            'snap_token' => $data['token'] ?? null,
            'redirect_url' => $data['redirect_url'] ?? null,
        ];
    }

    // ---------------- DOKU ----------------
    protected function doku(Order $order): array
    {
        $clientId = config('services.doku.client_id');

        if ($this->isSimulation() || empty($clientId)) {
            return [
                'method' => 'doku',
                'mode' => 'simulation',
                'instruction' => 'Pembayaran via DOKU (mode simulasi). Pada produksi, pelanggan diarahkan ke halaman checkout DOKU.',
                'payment_code' => 'DOKU'.random_int(100000, 999999),
            ];
        }

        // --- Implementasi nyata DOKU (Checkout API) di sini ---
        // Membentuk request signed sesuai dokumentasi DOKU dan mengembalikan URL checkout.
        return [
            'method' => 'doku',
            'mode' => 'live',
            'checkout_url' => null,
        ];
    }

    // ---------------- QRIS ----------------
    protected function qris(Order $order): array
    {
        $static = config('services.qris.static_image');

        return [
            'method' => 'qris',
            'mode' => $this->isSimulation() ? 'simulation' : 'live',
            'instruction' => 'Pindai kode QRIS berikut menggunakan aplikasi mobile banking / e-wallet (GoPay, OVO, DANA, ShopeePay, dll).',
            'qris_image' => $static,
            'amount' => (int) $order->total_amount,
            'expires_in_minutes' => 60,
        ];
    }

    // ---------------- Transfer Bank ----------------
    protected function bankTransfer(Order $order): array
    {
        return [
            'method' => 'bank_transfer',
            'mode' => 'manual',
            'instruction' => 'Transfer tepat sesuai nominal total ke rekening berikut, lalu konfirmasi pembayaran Anda.',
            'bank_name' => config('services.bank_transfer.bank_name'),
            'account_number' => config('services.bank_transfer.account_number'),
            'account_holder' => config('services.bank_transfer.account_holder'),
            'amount' => (int) $order->total_amount,
        ];
    }

    /**
     * Tandai order sebagai LUNAS. Dipanggil oleh webhook gateway atau,
     * pada mode simulasi, oleh tombol "Saya sudah bayar".
     */
    public function markPaid(Order $order, ?string $ref = null): void
    {
        $order->update([
            'payment_status' => 'paid',
            'order_status' => 'processing',
            'payment_ref' => $ref ?: $order->payment_ref,
            'paid_at' => now(),
        ]);
    }
}
