<div class="pcard reveal"
     data-qv
     data-name="{{ $product->name }}"
     data-cat="{{ $product->categoryLabel() }}"
     data-roast="{{ $product->roastLabel() }}"
     data-origin="{{ $product->origin }}"
     data-weight="{{ $product->weight_gram }}"
     data-price="{{ number_format($product->price, 0, ',', '.') }}"
     data-old="{{ $product->hasDiscount() ? number_format($product->original_price, 0, ',', '.') : '' }}"
     data-disc="{{ $product->discountPercent() }}"
     data-rating="{{ number_format($product->rating, 1) }}"
     data-rcount="{{ $product->rating_count }}"
     data-sold="{{ $product->soldLabel() }}"
     data-stock="{{ $product->stock }}"
     data-desc="{{ $product->description }}"
     data-img="{{ $product->image_url }}"
     data-detail="{{ route('products.show', $product->slug) }}"
     data-add="{{ route('cart.add', $product) }}">
    <a href="{{ route('products.show', $product->slug) }}" class="thumb">
        @if($product->image_url)
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
        @else
            <span>☕</span>
        @endif
        @if($product->hasDiscount())
            <span class="disc-badge">{{ $product->discountPercent() }}%<small>OFF</small></span>
        @endif
        @if($product->is_featured)
            <span class="sticker">⭐ Favorit</span>
        @elseif(($product->sold ?? 0) >= 1000)
            <span class="sticker">🔥 Laris</span>
        @endif
        <span class="roast-tag">{{ $product->roastLabel() }}</span>
    </a>
    <div class="body">
        <h3><a href="{{ route('products.show', $product->slug) }}" style="color:inherit">{{ $product->name }}</a></h3>
        <div class="price-row">
            <span class="price">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
            @if($product->hasDiscount())
                <span class="price-old">Rp{{ number_format($product->original_price, 0, ',', '.') }}</span>
            @endif
        </div>
        <div class="rate-row">
            <span class="stars">★ {{ number_format($product->rating, 1) }}</span>
            <span class="sold">{{ $product->soldLabel() }} terjual</span>
        </div>
        <div class="cardfoot">
            <span style="font-size:11.5px;color:var(--muted)">📍 {{ $product->origin ?: 'Indonesia' }}</span>
            @if($product->stock > 0)
                <form method="POST" action="{{ route('cart.add', $product) }}">@csrf
                    <button class="add-btn" title="Tambah ke keranjang" aria-label="Tambah ke keranjang">+</button>
                </form>
            @else
                <span class="stock-out">Habis</span>
            @endif
        </div>
    </div>
</div>
