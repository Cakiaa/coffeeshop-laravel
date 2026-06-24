@extends('layouts.admin')
@section('title', 'Produk')

@section('content')
<div class="section-head">
    <h2 style="font-size:20px;color:var(--coffee)">Daftar Produk</h2>
    <a href="{{ route('admin.products.create') }}" class="btn">+ Tambah Produk</a>
</div>

<div class="card table-scroll" style="padding:0">
    <table>
        <thead><tr><th>Nama</th><th>Kategori</th><th>Roast</th><th>Harga</th><th>Stok</th><th>Aktif</th><th></th></tr></thead>
        <tbody>
        @forelse($products as $p)
            <tr>
                <td><b>{{ $p->name }}</b><br><small style="color:var(--muted)">{{ $p->origin }}</small></td>
                <td>{{ $p->categoryLabel() }}</td>
                <td>{{ $p->roastLabel() }}</td>
                <td>Rp{{ number_format($p->price,0,',','.') }}</td>
                <td>{{ $p->stock }}</td>
                <td>@if($p->is_active)<span class="badge green">Ya</span>@else<span class="badge gray">Tidak</span>@endif</td>
                <td class="text-right" style="white-space:nowrap">
                    <a href="{{ route('admin.products.edit', $p) }}" class="btn sm ghost">Edit</a>
                    <form method="POST" action="{{ route('admin.products.destroy', $p) }}" style="display:inline" onsubmit="return confirm('Hapus produk ini?')">
                        @csrf @method('DELETE')
                        <button class="btn sm danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center" style="color:var(--muted);padding:30px">Belum ada produk.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:18px">{{ $products->links() }}</div>
@endsection
