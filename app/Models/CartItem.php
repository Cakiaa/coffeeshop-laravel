<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int     $id
 * @property int     $user_id
 * @property int     $product_id
 * @property int     $quantity
 * @property Product $product
 */
class CartItem extends Model
{
    protected $fillable = ['user_id', 'product_id', 'quantity'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function lineTotal(): float
    {
        return (float) ($this->quantity * ($this->product->price ?? 0));
    }
}
