@extends('layouts.admin')
@section('title', 'Live Chat')

@section('content')
@if($threads->count())
    <div class="card" style="padding:0;overflow:hidden">
        <table>
            <thead><tr><th>Pelanggan</th><th>Belum dibaca</th><th></th></tr></thead>
            <tbody>
            @foreach($threads as $t)
                @php $c = $customers[$t->user_id] ?? null; @endphp
                <tr>
                    <td><b>{{ $c->name ?? 'Pelanggan #'.$t->user_id }}</b><br><small style="color:var(--muted)">{{ $c->email ?? '' }}</small></td>
                    <td>@if(($unread[$t->user_id] ?? 0) > 0)<span class="badge red">{{ $unread[$t->user_id] }} baru</span>@else<span class="badge gray">—</span>@endif</td>
                    <td class="text-right"><a href="{{ route('admin.chat.show', $t->user_id) }}" class="btn sm">Buka Chat</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@else
    <div class="empty"><div class="ic">💬</div>Belum ada percakapan dari pelanggan.</div>
@endif
@endsection
