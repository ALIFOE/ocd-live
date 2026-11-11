<?php

namespace App\Models;

use App\Support\Money;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Package extends Model
{
    protected $fillable = [
        'slug', 'name', 'tagline', 'description', 'sessions_count', 'price', 'currency',
        'validity_days', 'modes', 'features', 'includes_announcement', 'is_featured',
        'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'modes' => 'array',
            'features' => 'array',
            'includes_announcement' => 'boolean',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'price' => 'integer',
            'sessions_count' => 'integer',
            'validity_days' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('price');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function supportsMode(string $mode): bool
    {
        return in_array($mode, $this->modes ?? [], true);
    }

    public function formattedPrice(): string
    {
        return Money::format($this->price, $this->currency);
    }

    public function unitPrice(): int
    {
        return (int) round($this->price / max(1, $this->sessions_count));
    }
}
