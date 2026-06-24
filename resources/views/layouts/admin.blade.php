<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Admin Ruang Rasa</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
@php
    $menu = [
        ['admin.dashboard', '🏠 Dashboard', 'admin.dashboard'],
        ['admin.products.index', '☕ Produk', 'admin.products.*'],
        ['admin.orders.index', '📦 Pesanan', 'admin.orders.*'],
        ['admin.chat.index', '💬 Live Chat', 'admin.chat.*'],
    ];
@endphp
<div class="admin">
    <aside class="admin-side">
        <div class="brand"><a href="{{ route('admin.dashboard') }}" class="brand" style="font-size:18px"><span class="logo" style="width:32px;height:32px;font-size:16px">☕</span> Admin Ruang Rasa</a></div>
        <nav>
            @foreach($menu as [$route, $label, $pattern])
                <a href="{{ route($route) }}" class="{{ request()->routeIs($pattern) ? 'active' : '' }}">{{ $label }}</a>
            @endforeach
            <a href="{{ route('home') }}">🛍 Lihat Toko</a>
        </nav>
        <div class="foot">
            <div style="margin-bottom:8px">{{ auth()->user()->name }}</div>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="btn sm ghost block" type="submit">Keluar</button>
            </form>
        </div>
    </aside>
    <div class="admin-main">
        <div class="admin-top"><h1>@yield('title', 'Dashboard')</h1></div>
        <div class="admin-body">
            @if(session('ok'))<div class="alert ok">✅ {{ session('ok') }}</div>@endif
            @if(session('error'))<div class="alert err">⚠️ {{ session('error') }}</div>@endif
            @if($errors->any())<div class="alert err">⚠️ {{ $errors->first() }}</div>@endif
            @yield('content')
        </div>
    </div>
</div>
<script src="{{ asset('js/app.js') }}"></script>
@yield('scripts')
</body>
</html>
