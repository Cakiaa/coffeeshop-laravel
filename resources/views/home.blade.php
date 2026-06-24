@extends('layouts.app')
@section('title', 'Kopi Specialty Nusantara')

@section('content')
@php $hasFilter = request()->hasAny(['q','category','roast']); @endphp

@unless($hasFilter)
<div class="container">
<section class="hero reveal">
    <span class="blob b1"></span><span class="blob b2"></span>
    <span class="badge-live"><span class="dot"></span> Fresh roast tiap hari</span>
    <h1>Kopi Specialty Nusantara,<br><span class="hl">langsung dari petani</span></h1>
    <p>Biji pilihan dari Gayo sampai Toraja, dipanggang sesuai pesanan dan dikirim cepat ke seluruh Indonesia. Belanja aman dengan banyak pilihan pembayaran.</p>
    <div class="cta-row">
        <a href="#katalog" class="btn white lg">🛒 Belanja Sekarang</a>
        <a href="{{ route('home', ['category'=>'sampler']) }}" class="btn lg" style="background:rgba(255,255,255,.18)">Coba Paket Sampler</a>
    </div>
    <div class="pills" style="margin-top:22px">
        <span>✓ Tanggal roasting jelas</span>
        <span>✓ QRIS & e-Wallet</span>
        <span>✓ Live chat penjual</span>
    </div>
</section>

<div class="cat-strip reveal">
    <h3>Kategori Pilihan</h3>
    <div class="cat-tiles">
        <a href="{{ route('home', ['category'=>'single_origin']) }}" class="cat-tile"><span class="ic">🌍</span><span>Single Origin</span></a>
        <a href="{{ route('home', ['category'=>'blend']) }}" class="cat-tile"><span class="ic">🫘</span><span>Blend</span></a>
        <a href="{{ route('home', ['category'=>'bubuk']) }}" class="cat-tile"><span class="ic">☕</span><span>Kopi Bubuk</span></a>
        <a href="{{ route('home', ['category'=>'sampler']) }}" class="cat-tile"><span class="ic">🎁</span><span>Paket Sampler</span></a>
        <a href="{{ route('home', ['roast'=>'light']) }}" class="cat-tile"><span class="ic">🌱</span><span>Light Roast</span></a>
        <a href="{{ route('home', ['roast'=>'dark']) }}" class="cat-tile"><span class="ic">🔥</span><span>Dark Roast</span></a>
    </div>
</div>
</div>
@endunless

<section class="section" id="katalog">
    <div class="container">
        <div class="section-head">
            <div>
                <h2>{{ request('q') ? 'Hasil: “'.request('q').'”' : 'Pilih Racikanmu' }} <span class="emoji">☕</span></h2>
                {{-- emoji ☕ bergoyang halus (playful) --}}
                <p>{{ $products->total() }} produk siap seduh</p>
            </div>
        </div>

        <form class="filterbar" method="GET" action="{{ route('home') }}">
            @if(request('q'))<input type="hidden" name="q" value="{{ request('q') }}">@endif
            <a href="{{ route('home') }}" class="chip {{ !$cat ? 'active' : '' }}">Semua</a>
            @foreach($categories as $key => $label)
                <a href="{{ route('home', ['category'=>$key]) }}" class="chip {{ $cat===$key ? 'active' : '' }}">{{ $label }}</a>
            @endforeach
            <select name="roast" onchange="this.form.submit()">
                <option value="">Semua Roast</option>
                <option value="light" @selected($roast==='light')>Light Roast</option>
                <option value="medium" @selected($roast==='medium')>Medium Roast</option>
                <option value="dark" @selected($roast==='dark')>Dark Roast</option>
            </select>
            <select name="sort" onchange="this.form.submit()">
                <option value="newest" @selected($sort==='newest')>Terbaru</option>
                <option value="price_asc" @selected($sort==='price_asc')>Harga Termurah</option>
                <option value="price_desc" @selected($sort==='price_desc')>Harga Tertinggi</option>
                <option value="name" @selected($sort==='name')>Nama A–Z</option>
            </select>
            @if($cat)<input type="hidden" name="category" value="{{ $cat }}">@endif
        </form>

        @if($products->count())
            <div class="product-grid">
                @foreach($products as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
            <div style="margin-top:24px">{{ $products->links() }}</div>
        @else
            <div class="empty"><div class="ic">🔍</div>Tidak ada produk yang cocok. Coba kata kunci lain.</div>
        @endif
    </div>
</section>
@endsection
