@extends('layouts.app')
@section('title', $product->name)

@section('content')
<section class="section">
    <div class="container">
        <p style="margin-bottom:18px"><a href="{{ route('home') }}">← Kembali ke katalog</a></p>

        <div class="detail">
            <div class="gallery">
                @if($product->image_url)<img src="{{ $product->image_url }}" alt="{{ $product->name }}">@else<span class="emoji">☕</span>@endif
            </div>
            <div>
                <span style="color:var(--orange-d);font-weight:700;text-transform:uppercase;font-size:12px;letter-spacing:.4px">{{ $product->categoryLabel() }}</span>
                <h1>{{ $product->name }}</h1>

                <div class="rate-strip">
                    <span class="stars">★ {{ number_format($product->rating, 1) }}</span>
                    <span>{{ $product->rating_count }} penilaian</span>
                    <span>{{ $product->soldLabel() }} terjual</span>
                </div>

                <div class="price-box">
                    @if($product->hasDiscount())
                        <span class="price-old">Rp{{ number_format($product->original_price, 0, ',', '.') }}</span><br>
                    @endif
                    <span class="big-price">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
                    @if($product->hasDiscount())<span class="disc-pill">-{{ $product->discountPercent() }}%</span>@endif
                </div>

                <div class="meta-tags">
                    <span class="tag">{{ $product->roastLabel() }}</span>
                    @if($product->origin)<span class="tag">📍 {{ $product->origin }}</span>@endif
                    <span class="tag">{{ $product->weight_gram }} gram</span>
                </div>

                @if($product->description)<p class="desc">{{ $product->description }}</p>@endif

                @if($product->stock > 0)
                    <p style="color:var(--green);font-size:13.5px;margin-bottom:14px">● Stok tersedia ({{ $product->stock }})</p>
                    <form method="POST" action="{{ route('cart.add', $product) }}">
                        @csrf
                        <div class="qty-row">
                            <div class="qty">
                                <button type="button" data-qty-dec>−</button>
                                <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}">
                                <button type="button" data-qty-inc>+</button>
                            </div>
                            <button class="btn lg" type="submit">🛒 Tambah ke Keranjang</button>
                        </div>
                    </form>
                @else
                    <p style="color:var(--red);font-weight:700;margin:14px 0">Stok habis</p>
                @endif

                @auth
                    <a href="{{ route('chat.index') }}" class="btn ghost">💬 Tanya penjual soal produk ini</a>
                @endauth
            </div>
        </div>

        @if($related->count())
            <div class="section-head" style="margin-top:46px"><h2>Mungkin Anda suka</h2></div>
            <div class="product-grid">
                @foreach($related as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
