@extends('layouts.admin')
@section('title', 'Pesanan')

@section('content')
<div class="section-head">
    <h2 style="font-size:20px;color:var(--coffee)">Semua Pesanan</h2>
    <form method="GET" action="{{ route('admin.orders.index') }}">
        <select name="status" onchange="this.form.submit()" style="padding:9px 12px;border:1px solid var(--line);border-radius:10px">
            <option value="">Semua Status</option>
            @foreach(['pending','processing','shipped','completed','cancelled'] as $st)
                <option value="{{ $st }}" @selected($s===$st)>{{ ucfirst($st) }}</option>
            @endforeach
        </select>
    </form>
</div>

<div class="card table-scroll" style="padding:0">
    <table>
        <thead><tr><th>No. Pesanan</th><th>Pelanggan</th><th>Tanggal</th><th>Total</th><th>Bayar</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse($orders as $o)
            <tr>
                <td><b>{{ $o->order_number }}</b></td>
                <td>{{ $o->customer_name }}</td>
                <td>{{ $o->created_at->format('d M Y') }}</td>
                <td>Rp{{ number_format($o->total_amount,0,',','.') }}</td>
                <td>@if($o->payment_status==='paid')<span class="badge green">Lunas</span>@else<span class="badge amber">{{ ucfirst($o->payment_status) }}</span>@endif</td>
                <td><span class="badge {{ $o->statusColor() }}">{{ ucfirst($o->order_status) }}</span></td>
                <td class="text-right"><a href="{{ route('admin.orders.show', $o) }}" class="btn sm ghost">Kelola</a></td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center" style="color:var(--muted);padding:30px">Tidak ada pesanan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:18px">{{ $orders->links() }}</div>
@endsection
