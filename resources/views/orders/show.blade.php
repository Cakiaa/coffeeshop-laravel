@extends('layouts.app')
@section('title', 'Pesanan '.$order->order_number)

@section('content')
@php
    $steps = ['pending'=>'Dibuat','processing'=>'Diproses','shipped'=>'Dikirim','completed'=>'Selesai'];
    $order_idx = array_search($order->order_status, array_keys($steps));
    if ($order->order_status === 'cancelled') $order_idx = -1;
@endphp
<section class="section">
    <div class="container" style="max-width:760px">
        <p style="margin-bottom:14px"><a href="{{ route('orders.index') }}">← Semua pesanan</a></p>
        <div class="section-head" style="margin-bottom:14px">
            <h2>{{ $order->order_number }}</h2>
            <span class="badge {{ $order->statusColor() }}">{{ ucfirst($order->order_status) }}</span>
        </div>

        @if($order->order_status === 'cancelled')
            <div class="alert err">Pesanan ini dibatalkan.</div>
        @else
        <div class="card">
            <div style="display:flex;justify-content:space-between;position:relative">
                @foreach($steps as $key => $label)
                    @php $done = $loop->index <= $order_idx; @endphp
                    <div style="flex:1;text-align:center;position:relative">
                        <div style="width:34px;height:34px;border-radius:50%;margin:0 auto;display:flex;align-items:center;justify-content:center;font-size:15px;
                            background:{{ $done ? 'var(--green)' : 'var(--cream-2)' }};color:{{ $done ? '#fff' : 'var(--muted)' }};font-weight:700">
                            {{ $done ? '✓' : $loop->iteration }}
                        </div>
                        <div style="font-size:12.5px;margin-top:6px;color:{{ $done ? 'var(--coffee)' : 'var(--muted)' }};font-weight:{{ $done ? 600 : 400 }}">{{ $label }}</div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        <div class="card">
            <h3>Item Pesanan</h3>
            <table>
                <tbody>
                @foreach($order->items as $it)
                    <tr>
                        <td>{{ $it->product_name }} <small style="color:var(--muted)">×{{ $it->quantity }}</small></td>
                        <td class="text-right">Rp{{ number_format($it->subtotal,0,',','.') }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <div class="summary-row" style="margin-top:10px"><span>Subtotal</span><span>Rp{{ number_format($order->subtotal,0,',','.') }}</span></div>
            <div class="summary-row"><span>Ongkir ({{ $order->shipping_courier }})</span><span>Rp{{ number_format($order->shipping_cost,0,',','.') }}</span></div>
            <div class="summary-row total"><span>Total</span><span>Rp{{ number_format($order->total_amount,0,',','.') }}</span></div>
        </div>

        <div class="card">
            <h3>Pengiriman & Pembayaran</h3>
            <div class="summary-row"><span>Penerima</span><b>{{ $order->customer_name }} ({{ $order->customer_phone }})</b></div>
            <div class="summary-row"><span>Alamat</span><span style="max-width:60%;text-align:right">{{ $order->shipping_address }}</span></div>
            <div class="summary-row"><span>Metode Bayar</span><b>{{ $order->paymentMethodLabel() }}</b></div>
            <div class="summary-row"><span>Status Bayar</span>
                @if($order->payment_status==='paid')<span class="badge green">Lunas</span>
                @elseif($order->payment_status==='pending')<span class="badge amber">Belum Bayar</span>
                @else<span class="badge red">{{ ucfirst($order->payment_status) }}</span>@endif
            </div>
        </div>

        @if($order->payment_status === 'pending')
            <a href="{{ route('payment.show', $order) }}" class="btn block lg">Selesaikan Pembayaran</a>
        @endif
    </div>
</section>
@endsection
