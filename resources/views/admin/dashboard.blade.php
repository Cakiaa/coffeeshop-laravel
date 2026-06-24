@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
@php
    $fmt = fn ($n) => 'Rp' . number_format($n, 0, ',', '.');
    $statusMeta = [
        'pending' => ['Menunggu', '#f5a623'], 'processing' => ['Diproses', '#3d7bf0'],
        'shipped' => ['Dikirim', '#a855f7'], 'completed' => ['Selesai', '#22c55e'], 'cancelled' => ['Batal', '#ef4444'],
    ];
@endphp

<div class="dash-head">
    <div>
        <h2>Halo, {{ auth()->user()->name }} 👋</h2>
        <p>Ringkasan toko per {{ now()->translatedFormat('d F Y') }}</p>
    </div>
    <a href="{{ route('admin.orders.index') }}" class="btn sm">Kelola Pesanan</a>
</div>

{{-- KPI CARDS --}}
<div class="kpi-grid">
    <div class="kpi kpi-accent">
        <div class="kpi-top"><span class="kpi-l">Omzet Bulan Ini</span><span class="kpi-ic">💰</span></div>
        <div class="kpi-n">{{ $fmt($stats['omzet_bulan']) }}</div>
        @if(!is_null($stats['growth']))
            <div class="kpi-trend {{ $stats['growth'] >= 0 ? 'up' : 'down' }}">
                {{ $stats['growth'] >= 0 ? '▲' : '▼' }} {{ abs($stats['growth']) }}% vs bulan lalu
            </div>
        @else
            <div class="kpi-trend">Belum ada pembanding</div>
        @endif
    </div>
    <div class="kpi">
        <div class="kpi-top"><span class="kpi-l">Total Omzet</span><span class="kpi-ic">📈</span></div>
        <div class="kpi-n">{{ $fmt($stats['omzet_total']) }}</div>
        <div class="kpi-trend muted">Sepanjang waktu</div>
    </div>
    <div class="kpi">
        <div class="kpi-top"><span class="kpi-l">Pesanan</span><span class="kpi-ic">📦</span></div>
        <div class="kpi-n">{{ number_format($stats['pesanan'],0,',','.') }}</div>
        <div class="kpi-trend muted">{{ $stats['pesanan_baru'] }} menunggu diproses</div>
    </div>
    <div class="kpi">
        <div class="kpi-top"><span class="kpi-l">Rata-rata / Order</span><span class="kpi-ic">🧾</span></div>
        <div class="kpi-n">{{ $fmt($stats['aov']) }}</div>
        <div class="kpi-trend muted">{{ $stats['lunas'] }} order lunas</div>
    </div>
    <div class="kpi">
        <div class="kpi-top"><span class="kpi-l">Pelanggan</span><span class="kpi-ic">👥</span></div>
        <div class="kpi-n">{{ number_format($stats['pelanggan'],0,',','.') }}</div>
        <div class="kpi-trend muted">{{ $stats['produk'] }} produk aktif</div>
    </div>
</div>

{{-- CHARTS ROW --}}
<div class="dash-grid">
    <div class="card chart-card">
        <div class="card-head">
            <h3>Tren Penjualan (14 hari)</h3>
            <span class="badge green">Lunas</span>
        </div>
        <div class="chart-box"><canvas id="salesChart"></canvas></div>
    </div>
    <div class="card chart-card">
        <div class="card-head"><h3>Status Pesanan</h3></div>
        <div class="chart-box sm"><canvas id="statusChart"></canvas></div>
        <div class="legend">
            @foreach($statusOrder as $i => $s)
                <span class="lg-item"><i style="background:{{ $statusMeta[$s][1] }}"></i>{{ $statusMeta[$s][0] }} ({{ $statusData[$i] }})</span>
            @endforeach
        </div>
    </div>
</div>

{{-- INSIGHTS ROW --}}
<div class="dash-grid-3">
    <div class="card">
        <div class="card-head"><h3>🏆 Produk Terlaris</h3></div>
        @php $maxQty = $topProducts->max('qty') ?: 1; @endphp
        @forelse($topProducts as $i => $tp)
            <div class="top-row">
                <span class="rank rank-{{ $i+1 }}">{{ $i+1 }}</span>
                <div class="top-info">
                    <b>{{ $tp->product_name }}</b>
                    <div class="mini-bar"><span style="width:{{ round($tp->qty / $maxQty * 100) }}%"></span></div>
                </div>
                <div class="top-val">{{ $tp->qty }} <small>terjual</small></div>
            </div>
        @empty
            <p class="muted-empty">Belum ada penjualan.</p>
        @endforelse
    </div>

    <div class="card">
        <div class="card-head"><h3>⚠️ Stok Menipis</h3></div>
        @forelse($lowStock as $p)
            <div class="low-row">
                <span>{{ $p->name }}</span>
                <span class="badge {{ $p->stock == 0 ? 'red' : ($p->stock <= 5 ? 'amber' : 'gray') }}">{{ $p->stock }} pcs</span>
            </div>
        @empty
            <p class="muted-empty">Semua stok aman ✅</p>
        @endforelse
        <a href="{{ route('admin.products.index') }}" class="btn ghost sm block" style="margin-top:12px">Kelola Stok</a>
    </div>

    <div class="card">
        <div class="card-head"><h3>💳 Metode Bayar</h3></div>
        @php
            $methodLabels = ['midtrans'=>'Midtrans','qris'=>'QRIS','doku'=>'DOKU','bank_transfer'=>'Transfer Bank'];
            $methodTotal = $methodCounts->sum() ?: 1;
        @endphp
        @forelse($methodCounts as $m => $c)
            <div class="low-row">
                <span>{{ $methodLabels[$m] ?? ucfirst($m) }}</span>
                <span class="muted">{{ round($c / $methodTotal * 100) }}%</span>
            </div>
            <div class="mini-bar"><span style="width:{{ round($c / $methodTotal * 100) }}%"></span></div>
        @empty
            <p class="muted-empty">Belum ada transaksi.</p>
        @endforelse
    </div>
</div>

{{-- RECENT ORDERS --}}
<div class="card" style="padding:0;overflow:hidden">
    <div class="card-head" style="padding:18px 22px 0"><h3>Pesanan Terbaru</h3>
        <a href="{{ route('admin.orders.index') }}" class="muted" style="font-size:13px">Lihat semua →</a></div>
    <div class="table-scroll">
    <table>
        <thead><tr><th>No. Pesanan</th><th>Pelanggan</th><th>Total</th><th>Bayar</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse($recent as $o)
            <tr>
                <td><b>{{ $o->order_number }}</b><br><small class="muted">{{ $o->created_at->format('d M, H:i') }}</small></td>
                <td>{{ $o->customer_name }}</td>
                <td>{{ $fmt($o->total_amount) }}</td>
                <td>@if($o->payment_status==='paid')<span class="badge green">Lunas</span>@elseif($o->payment_status==='pending')<span class="badge amber">Pending</span>@else<span class="badge red">{{ ucfirst($o->payment_status) }}</span>@endif</td>
                <td><span class="badge {{ $o->statusColor() }}">{{ ucfirst($o->order_status) }}</span></td>
                <td class="text-right"><a href="{{ route('admin.orders.show', $o) }}" class="btn sm ghost">Kelola</a></td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center muted" style="padding:30px">Belum ada pesanan.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
(function(){
    if (typeof Chart === 'undefined') return;
    Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
    Chart.defaults.color = '#9a7d6c';

    var labels = @json($chart['labels']);
    var omzet = @json($chart['omzet']);
    var orders = @json($chart['orders']);

    var ctx = document.getElementById('salesChart');
    if (ctx) {
        var g = ctx.getContext('2d').createLinearGradient(0,0,0,260);
        g.addColorStop(0,'rgba(238,77,45,0.28)'); g.addColorStop(1,'rgba(238,77,45,0)');
        new Chart(ctx,{type:'line',data:{labels:labels,datasets:[
            {label:'Omzet (Rp)',data:omzet,borderColor:'#ee4d2d',backgroundColor:g,borderWidth:2.5,fill:true,tension:.4,pointRadius:3,pointBackgroundColor:'#ee4d2d',yAxisID:'y'},
            {label:'Jumlah Order',data:orders,borderColor:'#3d7bf0',backgroundColor:'transparent',borderWidth:2,borderDash:[5,4],tension:.4,pointRadius:0,yAxisID:'y1'}
        ]},options:{responsive:true,maintainAspectRatio:false,interaction:{mode:'index',intersect:false},
            plugins:{legend:{display:true,labels:{usePointStyle:true,boxWidth:8,padding:16}},
                tooltip:{callbacks:{label:function(c){return c.dataset.yAxisID==='y'?' Omzet: Rp'+Number(c.raw).toLocaleString('id-ID'):' Order: '+c.raw;}}}},
            scales:{y:{position:'left',grid:{color:'rgba(0,0,0,.05)'},ticks:{callback:function(v){return 'Rp'+(v/1000)+'k';}}},
                y1:{position:'right',grid:{display:false},ticks:{precision:0}},x:{grid:{display:false}}}}});
    }

    var sc = document.getElementById('statusChart');
    if (sc) {
        new Chart(sc,{type:'doughnut',data:{labels:@json(array_map(fn($s)=>$statusMeta[$s][0],$statusOrder)),
            datasets:[{data:@json($statusData),backgroundColor:['#f5a623','#3d7bf0','#a855f7','#22c55e','#ef4444'],borderWidth:0}]},
            options:{responsive:true,maintainAspectRatio:false,cutout:'66%',plugins:{legend:{display:false}}}});
    }
})();
</script>
@endsection
