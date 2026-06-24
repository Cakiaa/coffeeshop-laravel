<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int    $id
 * @property string $order_number
 * @property int    $user_id
 * @property string $customer_name
 * @property string $customer_phone
 * @property string $shipping_address
 * @property string $shipping_courier
 * @property float  $shipping_cost
 * @property float  $subtotal
 * @property float  $total_amount
 * @property string $payment_method
 * @property string $payment_status
 * @property string $order_status
 * @property string|null $payment_ref
 * @property string|null $payment_payload
 * @property \Illuminate\Support\Carbon|null $paid_at
 */
class Order extends Model
{
    protected $fillable = [
        'order_number', 'user_id', 'customer_name', 'customer_phone',
        'shipping_address', 'shipping_courier', 'shipping_cost',
        'subtotal', 'total_amount', 'payment_method', 'payment_status',
        'order_status', 'payment_ref', 'payment_payload', 'paid_at',
    ];

    protected $casts = [
        'shipping_cost' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function paymentMethodLabel(): string
    {
        return match ($this->payment_method) {
            'midtrans' => 'Midtrans',
            'doku' => 'DOKU',
            'qris' => 'QRIS',
            'bank_transfer' => 'Transfer Bank',
            default => '-',
        };
    }

    public function statusColor(): string
    {
        return match ($this->order_status) {
            'pending' => 'gray',
            'processing' => 'blue',
            'shipped' => 'amber',
            'completed' => 'green',
            'cancelled' => 'red',
            default => 'gray',
        };
    }

    public function decodedPayload(): array
    {
        if (! $this->payment_payload) {
            return [];
        }
        $data = json_decode($this->payment_payload, true);
        return is_array($data) ? $data : [];
    }
}
