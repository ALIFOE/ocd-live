<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Séances achetées via un package (journal : total / utilisées / expiration). */
class Credit extends Model
{
    protected $fillable = [
        'user_id', 'business_id', 'package_id', 'payment_id', 'sessions_total', 'sessions_used', 'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'sessions_total' => 'integer',
            'sessions_used' => 'integer',
            'expires_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function remaining(): int
    {
        return max(0, $this->sessions_total - $this->sessions_used);
    }

    public function isUsable(): bool
    {
        return $this->remaining() > 0 && ($this->expires_at === null || $this->expires_at->isFuture());
    }

    public function scopeUsable(Builder $query): Builder
    {
        return $query->whereColumn('sessions_used', '<', 'sessions_total')
            ->where(fn (Builder $q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()));
    }
}
