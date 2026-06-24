<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    protected $fillable = ['user_id', 'title', 'body', 'url', 'icon'];

    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'is_read' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function send(int $userId, string $title, ?string $body = null, ?string $url = null, string $icon = '🔔'): self
    {
        return static::create([
            'user_id' => $userId,
            'title' => $title,
            'body' => $body,
            'url' => $url,
            'icon' => $icon,
            'is_read' => false,
        ]);
    }
}
