<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShortLink extends Model
{
    protected $fillable = [
        'code',
        'target_url',
        'creator_token',
        'is_seeded',
        'click_count',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'is_seeded' => 'boolean',
            'click_count' => 'integer',
            'expires_at' => 'datetime',
        ];
    }

    public function clicks(): HasMany
    {
        return $this->hasMany(ShortLinkClick::class);
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }
}
