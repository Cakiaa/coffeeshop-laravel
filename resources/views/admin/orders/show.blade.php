@extends('layouts.admin')
@section('title', 'Pesanan '.$order->order_number)

@section('content')
<p style="margin-bottom:14px"><a href="{{ route('admin.orders.index') }}">← Semua pesanan</a></p>

<div style="display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start">
    <div class="card" style="padding:0;overflow:hidden">
        <div style="padding:16px 20px;border-bottom:1px solid var(--line);display:flex;justify-content:space-between;align-items:center">
            <b style="color:var(--coffee)">{{ $order->order_number }}</b>
            <span class="badge {{ $order->statusColor() }}">{{ ucfirst($order->order_status) }}</span>
        </div>
        <table>
            <tbody>
            @foreach($order->items as $it)
                <tr><td>{{ $it->product_name }} <small style="color:var(--muted)">×{{ $it->quantity }}</small></td>
                    <td class="text-right">Rp{{ number_format($it->subtotal,0,',','.') }}</td></tr>
            @endforeach
            </tbody>
        </table>
        <div style="padding:16px 20px">
            <div class="summary-row"><span>Subtotal</span><span>Rp{{ number_format($order->subtotal,0,',','.') }}</span></div>
            <div class="summary-row"><span>Ongkir ({{ $order->shipping_courier }})</span><span>Rp{{ number_format($order->shipping_cost,0,',','.') }}</span></div>
            <div class="summary-row total"><span>Total</span><span>Rp{{ number_format($order->total_amount,0,',','.') }}</span></div>
        </div>
    </div>

    <div>
        <div class="card">
            <h3>Pelanggan</h3>
            <p><b>{{ $order->customer_name }}</b><br>{{ $order->customer_phone }}</p>
            <p style="margin-top:8px;font-size:14px;color:#5b463c">{{ $order->shipping_address }}</p>
        </div>

        <div class="card">
            <h3>Pembayaran</h3>
            <div class="summary-row"><span>Metode</span><b>{{ $order->paymentMethodLabel() }}</b></div>
            <div class="summary-row"><span>Status</span>
                @if($order->payment_status==='paid')<span class="badge green">Lunas</span>@else<span class="badge amber">{{ ucfirst($order->payment_status) }}</span>@endif</div>
            @if($order->payment_status !== 'paid')
                <form method="POST" action="{{ route('admin.orders.paid', $order) }}" style="margin-top:10px">@csrf
                    <button class="btn block">Tandai Lunas</button>
                </form>
            @endif
        </div>

        <div class="card">
            <h3>Ubah Status Pesanan</h3>
            <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                @csrf @method('PATCH')
                <div class="form-row">
                    <select name="order_status">
                        @foreach(['pending','processing','shipped','completed','cancelled'] as $st)
                            <option value="{{ $st }}" @selected($order->order_status===$st)>{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="btn block">Perbarui Status</button>
            </form>
        </div>
    </div>
</div>
@endsection
