@extends('layouts.app')
@section('title', 'Live Chat')

@section('content')
<section class="section">
    <div class="container" style="max-width:760px">
        <div class="section-head"><h2>💬 Live Chat dengan Penjual</h2></div>

        <div class="chat-wrap" data-chat data-poll="{{ route('chat.poll') }}" data-last="{{ $messages->last()->id ?? 0 }}" style="grid-template-columns:1fr">
            <div class="chat-main">
                <div class="chat-head"><span class="avatar-sm">☕</span> Tim Ruang Rasa <span style="font-size:12px;color:var(--green);font-weight:400">● online</span></div>
                <div class="chat-thread" data-chat-thread>
                    @forelse($messages as $m)
                        <div class="bubble {{ $m->sender_role==='customer' ? 'mine' : 'theirs' }}">
                            {{ $m->body }}<span class="t">{{ $m->created_at->format('H:i') }}</span>
                        </div>
                    @empty
                        <p style="text-align:center;color:var(--muted);margin-top:30px">Halo! 👋 Ada yang bisa kami bantu soal kopi pilihanmu?</p>
                    @endforelse
                </div>
                <form class="chat-input" method="POST" action="{{ route('chat.store') }}">
                    @csrf
                    <input name="body" placeholder="Tulis pesan…" autocomplete="off" required>
                    <button class="btn">Kirim</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
