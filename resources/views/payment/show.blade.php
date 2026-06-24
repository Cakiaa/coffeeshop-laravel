@extends('layouts.app')
@section('title', 'Pembayaran')

@section('content')
<section class="section">
    <div class="container" style="max-width:680px">
        <div class="section-head"><h2>Selesaikan Pembayaran</h2></div>

        <div class="card">
            <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px">
                <div><small style="color:var(--muted)">No. Pesanan</small><br><b>{{ $order->order_number }}</b></div>
                <div class="text-right"><small style="color:var(--muted)">Total Bayar</small><br>
                    <b style="font-size:22px;color:var(--coffee)">Rp{{ number_format($order->total_amount,0,',','.') }}</b></div>
            </div>
        </div>

        <div class="card">
            <h3>{{ $order->paymentMethodLabel() }}</h3>
            @if(!empty($payload['instruction']))<p style="color:#5b463c;margin-bottom:14px">{{ $payload['instruction'] }}</p>@endif

            @switch($order->payment_method)
                @case('bank_transfer')
                    <div style="background:var(--cream);border-radius:12px;padding:16px">
                        <div class="summary-row"><span>Bank</span><b>{{ $payload['bank_name'] ?? '-' }}</b></div>
                        <div class="summary-row"><span>No. Rekening</span><b style="font-size:18px;letter-spacing:1px">{{ $payload['account_number'] ?? '-' }}</b></div>
                        <div class="summary-row"><span>Atas Nama</span><b>{{ $payload['account_holder'] ?? '-' }}</b></div>
                        <div class="summary-row total"><span>Nominal</span><span>Rp{{ number_format($order->total_amount,0,',','.') }}</span></div>
                    </div>
                    @break
                @case('qris')
                    <div style="text-align:center;padding:10px">
                        @if(!empty($payload['qris_image']))
                            <img src="{{ $payload['qris_image'] }}" alt="QRIS" style="max-width:260px;margin:0 auto;border:1px solid var(--line);border-radius:14px;padding:10px;background:#fff">
                        @else
                            <div style="width:240px;height:240px;margin:0 auto;border:2px dashed var(--line);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:80px;background:#fff">📱</div>
                            <p style="color:var(--muted);font-size:13px;margin-top:10px">QR akan tampil di sini setelah QRIS dikonfigurasi.</p>
                        @endif
                        <p style="margin-top:12px">Nominal: <b>Rp{{ number_format($order->total_amount,0,',','.') }}</b></p>
                    </div>
                    @break
                @case('midtrans')
                    <div style="background:var(--cream);border-radius:12px;padding:16px">
                        @if(!empty($payload['va_number']))
                            <div class="summary-row"><span>Bank VA</span><b>{{ $payload['bank'] ?? 'BCA' }}</b></div>
                            <div class="summary-row"><span>Nomor Virtual Account</span><b style="font-size:18px;letter-spacing:1px">{{ $payload['va_number'] }}</b></div>
                        @endif
                        @if(!empty($payload['snap_token']))<div class="summary-row"><span>Snap Token</span><code>{{ $payload['snap_token'] }}</code></div>@endif
                        <p style="font-size:13px;color:var(--muted);margin-top:8px">Pada produksi, tombol bayar membuka popup Midtrans Snap.</p>
                    </div>
                    @break
                @default
                    <div style="background:var(--cream);border-radius:12px;padding:16px">
                        @if(!empty($payload['payment_code']))<div class="summary-row"><span>Kode Pembayaran</span><b>{{ $payload['payment_code'] }}</b></div>@endif
                    </div>
            @endswitch
        </div>

        @if($order->payment_status === 'paid')
            <div class="alert ok">✅ Pembayaran sudah diterima. Pesanan sedang diproses.</div>
            <a href="{{ route('orders.show', $order) }}" class="btn block lg">Lihat Status Pesanan</a>
        @else
            @if($simulation || $order->payment_method === 'bank_transfer')
                <form method="POST" action="{{ route('payment.confirm', $order) }}">
                    @csrf
                    <button class="btn block lg" type="submit">Saya Sudah Bayar</button>
                </form>
                <p style="font-size:12px;color:var(--muted);text-align:center;margin-top:10px">
                    @if($simulation)Mode simulasi: menandai pesanan lunas tanpa transaksi nyata. @endif
                    Pada produksi, status berubah otomatis via webhook gateway.
                </p>
            @else
                <div class="alert">⏳ Menunggu pembayaran. Status akan diperbarui otomatis setelah pembayaran dikonfirmasi gateway.</div>
            @endif
            <a href="{{ route('orders.show', $order) }}" class="btn ghost block" style="margin-top:10px">Lihat Pesanan</a>
        @endif
    </div>
</section>
@endsection
