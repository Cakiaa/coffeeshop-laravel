@extends('layouts.admin')
@section('title', $product->exists ? 'Edit Produk' : 'Tambah Produk')

@section('content')
<p style="margin-bottom:14px"><a href="{{ route('admin.products.index') }}">← Kembali ke daftar produk</a></p>

<div class="card" style="max-width:720px">
    <form method="POST" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data">
        @csrf
        @if($product->exists) @method('PUT') @endif

        <div class="form-row"><label>Nama Produk</label>
            <input name="name" value="{{ old('name', $product->name) }}" required></div>

        <div class="grid2">
            <div class="form-row"><label>Kategori</label>
                <select name="category" required>
                    @foreach(['single_origin'=>'Single Origin','blend'=>'Blend','bubuk'=>'Kopi Bubuk','sampler'=>'Paket Sampler'] as $k=>$v)
                        <option value="{{ $k }}" @selected(old('category',$product->category)===$k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-row"><label>Roast Level</label>
                <select name="roast_level" required>
                    @foreach(['light'=>'Light','medium'=>'Medium','dark'=>'Dark'] as $k=>$v)
                        <option value="{{ $k }}" @selected(old('roast_level',$product->roast_level)===$k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid3">
            <div class="form-row"><label>Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}" min="0" required></div>
            <div class="form-row"><label>Stok</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" min="0" required></div>
            <div class="form-row"><label>Berat (gram)</label>
                <input type="number" name="weight_gram" value="{{ old('weight_gram', $product->weight_gram ?? 250) }}" min="1" required></div>
        </div>

        <div class="form-row"><label>Asal Daerah</label>
            <input name="origin" value="{{ old('origin', $product->origin) }}" placeholder="mis. Aceh, Gayo"></div>

        <div class="form-row"><label>Deskripsi / Profil Rasa</label>
            <textarea name="description">{{ old('description', $product->description) }}</textarea></div>

        <div class="form-row"><label>Foto Produk</label>
            <input type="file" name="image" accept="image/*">
            @if($product->image_url)<img src="{{ $product->image_url }}" style="width:80px;border-radius:10px;margin-top:8px">@endif
        </div>

        <div class="form-row">
            <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
                <input type="checkbox" name="is_active" value="1" style="width:auto" @checked(old('is_active', $product->exists ? $product->is_active : true))>
                Tampilkan produk di toko
            </label>
        </div>

        <button class="btn lg" type="submit">{{ $product->exists ? 'Simpan Perubahan' : 'Tambah Produk' }}</button>
    </form>
</div>
@endsection
