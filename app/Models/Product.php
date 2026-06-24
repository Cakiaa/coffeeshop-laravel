<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name', 'slug', 'category', 'roast_level', 'origin',
        'description', 'price', 'original_price', 'stock', 'weight_gram',
        'image_url', 'is_active', 'rating', 'rating_count', 'sold', 'is_featured',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'original_price' => 'decimal:2',
        'rating' => 'decimal:1',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function getImageOrPlaceholderAttribute(): ?string
    {
        return $this->image_url ?: null;
    }

    public function hasDiscount(): bool
    {
        return $this->original_price && $this->original_price > $this->price;
    }

    public function discountPercent(): int
    {
        if (! $this->hasDiscount()) {
            return 0;
        }
        return (int) round((($this->original_price - $this->price) / $this->original_price) * 100);
    }

    public function soldLabel(): string
    {
        $s = (int) $this->sold;
        if ($s >= 1000) {
            return rtrim(rtrim(number_format($s / 1000, 1, ',', '.'), '0'), ',').'rb';
        }
        return (string) $s;
    }

    public function categoryLabel(): string
    {
        return match ($this->category) {
            'single_origin' => 'Single Origin',
            'blend' => 'Blend',
            'bubuk' => 'Kopi Bubuk',
            'sampler' => 'Paket Sampler',
            default => ucfirst($this->category),
        };
    }

    public function roastLabel(): string
    {
        return match ($this->roast_level) {
            'light' => 'Light Roast',
            'medium' => 'Medium Roast',
            'dark' => 'Dark Roast',
            default => ucfirst($this->roast_level),
        };
    }
}
