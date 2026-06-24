@extends('layouts.admin')
@section('title', 'Chat — '.$user->name)

@section('content')
<div class="chat-wrap">
    <aside class="chat-side">
        @foreach($threads as $t)
            @php $c = $customers[$t->user_id] ?? null; @endphp
            <a href="{{ route('admin.chat.show', $t->user_id) }}" class="{{ $t->user_id == $user->id ? 'active' : '' }}">
                <span class="avatar-sm">{{ strtoupper(substr($c->name ?? 'P', 0, 1)) }}</span>
                <span><b>{{ $c->name ?? 'Pelanggan' }}</b></span>
            </a>
        @endforeach
    </aside>
    <div class="chat-main">
        <div class="chat-head"><span class="avatar-sm">{{ strtoupper(substr($user->name,0,1)) }}</span> {{ $user->name }}</div>
        <div class="chat-thread">
            @forelse($messages as $m)
                <div class="bubble {{ $m->sender_role==='admin' ? 'mine' : 'theirs' }}">
                    {{ $m->body }}<span class="t">{{ $m->created_at->format('d M H:i') }}</span>
                </div>
            @empty
                <p style="text-align:center;color:var(--muted);margin-top:30px">Belum ada pesan.</p>
            @endforelse
        </div>
        <form class="chat-input" method="POST" action="{{ route('admin.chat.reply', $user) }}">
            @csrf
            <input name="body" placeholder="Tulis balasan…" autocomplete="off" required>
            <button class="btn">Kirim</button>
        </form>
    </div>
</div>
@endsection
