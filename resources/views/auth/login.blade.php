@extends('layouts.app')
@php $activeTab = old('_tab', request('tab', 'login')); @endphp
@section('title', $activeTab === 'register' ? 'Daftar' : 'Masuk')

@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <div class="logo-lg">☕</div>

        {{-- Tab --}}
        <div class="auth-tabs">
            <button type="button"
                    class="auth-tab {{ $activeTab === 'login' ? 'active' : '' }}"
                    onclick="switchTab('login')">Masuk</button>
            <button type="button"
                    class="auth-tab {{ $activeTab === 'register' ? 'active' : '' }}"
                    onclick="switchTab('register')">Daftar</button>
        </div>

        {{-- ===== PANEL MASUK ===== --}}
        <div id="panel-login" class="auth-panel" style="{{ $activeTab === 'register' ? 'display:none' : '' }}">
            <p class="sub">Masuk untuk belanja kopi favoritmu</p>

            <a href="{{ route('auth.redirect', 'google') }}" class="social-btn google">
                <span style="font-weight:800;color:#4285F4">G</span> Masuk dengan Google
            </a>
            <a href="{{ route('auth.redirect', 'apple') }}" class="social-btn apple">
                 Masuk dengan Apple
            </a>

            <div class="divider">atau dengan email</div>

            @if($errors->hasAny(['email', 'password']) && old('_tab') === 'login')
                <p class="form-error">{{ $errors->first() }}</p>
            @endif

            <form method="POST" action="{{ route('login.password') }}" style="text-align:left">
                @csrf
                <input type="hidden" name="_tab" value="login">
                <div class="form-row">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           placeholder="nama@email.com" required>
                </div>
                <div class="form-row">
                    <label>Kata Sandi</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>
                <button class="btn block lg" type="submit">Masuk</button>
            </form>

            @if(config('services.auth_demo.allow'))
                <div class="divider">mode pengembangan</div>
                <a href="{{ route('auth.demo') }}" class="btn ghost block">⚡ Login Demo (tanpa OAuth)</a>
                <p style="font-size:12px;color:var(--muted);margin-top:14px">
                    Akun demo: <b>budi@ruangrasa.test</b> / customer123 &nbsp;·&nbsp;
                    Admin: <b>admin@ruangrasa.test</b> / admin123
                </p>
            @endif
        </div>

        {{-- ===== PANEL DAFTAR ===== --}}
        <div id="panel-register" class="auth-panel" style="{{ $activeTab === 'login' ? 'display:none' : '' }}">
            <p class="sub">Buat akun baru, gratis!</p>

            <a href="{{ route('auth.redirect', 'google') }}" class="social-btn google">
                <span style="font-weight:800;color:#4285F4">G</span> Daftar dengan Google
            </a>

            <div class="divider">atau dengan email</div>

            @if($errors->any() && old('_tab') === 'register')
                <p class="form-error">{{ $errors->first() }}</p>
            @endif

            <form method="POST" action="{{ route('register') }}" style="text-align:left">
                @csrf
                <input type="hidden" name="_tab" value="register">
                <div class="form-row">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           placeholder="Nama kamu" required>
                </div>
                <div class="form-row">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           placeholder="nama@email.com" required>
                </div>
                <div class="form-row">
                    <label>Kata Sandi</label>
                    <input type="password" name="password" placeholder="Minimal 8 karakter" required>
                </div>
                <div class="form-row">
                    <label>Ulangi Kata Sandi</label>
                    <input type="password" name="password_confirmation" placeholder="••••••••" required>
                </div>
                <button class="btn block lg" type="submit">Buat Akun</button>
            </form>
        </div>

    </div>
</div>

<style>
.auth-tabs {
    display: flex;
    gap: 0;
    border-bottom: 2px solid var(--border, #e5e7eb);
    margin-bottom: 20px;
}
.auth-tab {
    flex: 1;
    padding: 10px 0;
    background: none;
    border: none;
    cursor: pointer;
    font-size: 15px;
    font-weight: 500;
    color: var(--muted, #6b7280);
    border-bottom: 2px solid transparent;
    margin-bottom: -2px;
    transition: color .15s, border-color .15s;
}
.auth-tab.active {
    color: var(--primary, #4285F4);
    border-bottom-color: var(--primary, #4285F4);
    font-weight: 700;
}
.form-error {
    background: #fef2f2;
    color: #dc2626;
    border: 1px solid #fecaca;
    border-radius: 8px;
    padding: 10px 14px;
    font-size: 14px;
    margin-bottom: 14px;
}
</style>

<script>
function switchTab(tab) {
    document.getElementById('panel-login').style.display    = tab === 'login'    ? '' : 'none';
    document.getElementById('panel-register').style.display = tab === 'register' ? '' : 'none';
    document.querySelectorAll('.auth-tab').forEach(function(el, i) {
        el.classList.toggle('active', (i === 0) === (tab === 'login'));
    });
}
</script>
@endsection
