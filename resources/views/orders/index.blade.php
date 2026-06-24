@extends('layouts.app')
@section('title', 'Pesanan Saya')

@section('content')
<section class="section">
    <div class="container">
        <div class="section-head"><h2>📦 Pesanan Saya</h2></div>

        @if($orders->count())
            <div class="card table-scroll" style="padding:0">
                <table>
                    <thead><tr><th>No. Pesanan</th><th>Tanggal</th><th>Total</th><th>Bayar</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                    @foreach($orders as $o)
                        <tr>
                            <td><b>{{ $o->order_number }}</b></td>
                            <td>{{ $o->created_at->format('d M Y') }}</td>
                            <td>Rp{{ number_format($o->total_amount,0,',','.') }}</td>
                            <td>
                                @if($o->payment_status==='paid')<span class="badge green">Lunas</span>
                                @elseif($o->payment_status==='pending')<span class="badge amber">Belum Bayar</span>
                                @else<span class="badge red">{{ ucfirst($o->payment_status) }}</span>@endif
                            </td>
                            <td><span class="badge {{ $o->statusColor() }}">{{ ucfirst($o->order_status) }}</span></td>
                            <td class="text-right"><a href="{{ route('orders.show', $o) }}" class="btn sm ghost">Detail</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div style="margin-top:20px">{{ $orders->links() }}</div>
        @else
            <div class="empty"><div class="ic">📦</div>Belum ada pesanan.<br>
                <a href="{{ route('home') }}" class="btn" style="margin-top:16px">Belanja Sekarang</a></div>
        @endif
    </div>
</section>
@endsection
