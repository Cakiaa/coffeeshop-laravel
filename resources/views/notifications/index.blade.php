@extends('layouts.app')
@section('title', 'Notifikasi')

@section('content')
<section class="section">
    <div class="container" style="max-width:680px">
        <div class="section-head"><h2>🔔 Notifikasi</h2></div>

        @forelse($notifications as $n)
            <a href="{{ route('notifications.open', $n) }}" class="card" style="display:flex;gap:14px;align-items:flex-start;text-decoration:none;color:inherit;{{ $n->is_read ? '' : 'border-left:4px solid var(--caramel)' }}">
                <span style="font-size:26px">{{ $n->icon }}</span>
                <span style="flex:1">
                    <b style="color:var(--coffee)">{{ $n->title }}</b>
                    @if($n->body)<div style="font-size:14px;color:#5b463c;margin-top:2px">{{ $n->body }}</div>@endif
                    <small style="color:var(--muted)">{{ $n->created_at->diffForHumans() }}</small>
                </span>
            </a>
        @empty
            <div class="empty"><div class="ic">🔔</div>Belum ada notifikasi.</div>
        @endforelse

        <div style="margin-top:18px">{{ $notifications->links() }}</div>
    </div>
</section>
@endsection
