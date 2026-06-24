<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kopi Specialty Nusantara') · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
@php $u = auth()->user(); @endphp
<div class="marquee" aria-hidden="true">
    <div class="track">
        <span>✦ KOPI SEGAR DARI PETANI LOKAL <b>·</b></span><span>🚚 GRATIS ONGKIR MIN. 150K <b>·</b></span>
        <span>⚡ BAYAR PAKAI QRIS & E-WALLET <b>·</b></span><span>🔥 ROASTED ON DEMAND <b>·</b></span>
        <span>✦ KOPI SEGAR DARI PETANI LOKAL <b>·</b></span><span>🚚 GRATIS ONGKIR MIN. 150K <b>·</b></span>
        <span>⚡ BAYAR PAKAI QRIS & E-WALLET <b>·</b></span><span>🔥 ROASTED ON DEMAND <b>·</b></span>
    </div>
</div>
<header class="nav">
    <div class="container nav-inner">
        <a href="{{ route('home') }}" class="brand"><span class="logo">☕</span> Ruang Rasa</a>

        <form class="search" method="GET" action="{{ route('home') }}">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kopi, asal daerah…">
            <button type="submit">🔎</button>
        </form>

        <nav class="nav-links">
            <a href="{{ route('home') }}">Katalog</a>
            @auth
                <a href="{{ route('chat.index') }}" title="Live chat">💬</a>
                <a href="{{ route('notifications.index') }}" class="nav-badge" title="Notifikasi">🔔
                    <span class="count" data-notif-badge data-url="{{ route('notifications.count') }}"
                          style="{{ $globalNotifCount ? '' : 'display:none' }}">{{ $globalNotifCount }}</span>
                </a>
                <a href="{{ route('cart.index') }}" class="nav-badge" title="Keranjang">🛒
                    @if($globalCartCount)<span class="count">{{ $globalCartCount }}</span>@endif
                </a>
                <a href="{{ route('orders.index') }}">Pesanan</a>
                @if($u->isAdmin())<a href="{{ route('admin.dashboard') }}">⚙️ Admin</a>@endif
                <span class="avatar-pill">
                    @if($u->avatar)<img src="{{ $u->avatar }}" alt="">@else<span class="ph">{{ strtoupper(substr($u->name,0,1)) }}</span>@endif
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button class="linklike" type="submit">Keluar</button>
                    </form>
                </span>
            @else
                <a href="{{ route('cart.index') }}" title="Keranjang">🛒</a>
                <a href="{{ route('login') }}" class="btn sm">Masuk</a>
            @endauth
        </nav>
    </div>
</header>

<main>
    @if(session('ok'))<div class="container" style="margin-top:18px"><div class="alert ok">✅ {{ session('ok') }}</div></div>@endif
    @if(session('error'))<div class="container" style="margin-top:18px"><div class="alert err">⚠️ {{ session('error') }}</div></div>@endif
    @if($errors->any())<div class="container" style="margin-top:18px"><div class="alert err">⚠️ {{ $errors->first() }}</div></div>@endif

    @yield('content')
</main>

{{-- QUICK VIEW MODAL (detail produk saat kartu ditekan) --}}
<div class="qv-overlay" id="quickview" aria-hidden="true">
    <div class="qv-modal" role="dialog" aria-modal="true" aria-label="Detail produk">
        <button class="qv-close" type="button" data-qv-close aria-label="Tutup">✕</button>
        <div class="qv-grid">
            <div class="qv-img" id="qvImg"><span>☕</span></div>
            <div class="qv-body">
                <span class="qv-cat" id="qvCat"></span>
                <h2 id="qvName"></h2>
                <div class="qv-rate">
                    <span class="stars" id="qvRating">★ 0.0</span>
                    <span id="qvSold"></span>
                </div>
                <div class="qv-price-box">
                    <span class="qv-old" id="qvOld" style="display:none"></span>
                    <span class="qv-price" id="qvPrice"></span>
                    <span class="disc-pill" id="qvDisc" style="display:none"></span>
                </div>
                <div class="qv-tags" id="qvTags"></div>
                <p class="qv-desc" id="qvDesc"></p>
                <form method="POST" id="qvForm" action="#">
                    @csrf
                    <div class="qv-actions">
                        <div class="qty">
                            <button type="button" data-qty-dec>−</button>
                            <input type="number" name="quantity" id="qvQty" value="1" min="1">
                            <button type="button" data-qty-inc>+</button>
                        </div>
                        <button class="btn" type="submit" id="qvAdd">🛒 Tambah ke Keranjang</button>
                        <a class="btn ghost" id="qvDetail" href="#">Detail Lengkap →</a>
                    </div>
                </form>
                <p id="qvOos" style="display:none;color:var(--red);font-weight:700;margin-top:8px">Stok habis</p>
            </div>
        </div>
    </div>
</div>

<footer class="footer">
    <div class="container">
        <div class="cols">
            <div>
                <h4>☕ Ruang Rasa</h4>
                <p style="font-size:14px;max-width:340px">Toko kopi specialty Nusantara. Biji segar, dipanggang dengan cinta, dikirim langsung ke cangkir Anda.</p>
            </div>
            <div>
                <h4>Belanja</h4>
                <a href="{{ route('home', ['category'=>'single_origin']) }}">Single Origin</a>
                <a href="{{ route('home', ['category'=>'blend']) }}">Blend</a>
                <a href="{{ route('home', ['category'=>'bubuk']) }}">Kopi Bubuk</a>
                <a href="{{ route('home', ['category'=>'sampler']) }}">Paket Sampler</a>
            </div>
            <div>
                <h4>Bantuan</h4>
                @auth<a href="{{ route('chat.index') }}">Live Chat Penjual</a>@endauth
                <a href="{{ route('home') }}">Cara Pemesanan</a>
                <a href="{{ route('home') }}">Metode Pembayaran</a>
            </div>
        </div>
        <div class="copy">© {{ date('Y') }} Ruang Rasa — Dibuat dengan ☕ dan Laravel.</div>
    </div>
</footer>

<script src="{{ asset('js/app.js') }}"></script>
@yield('scripts')
</body>
</html>
