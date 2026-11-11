<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use App\Support\Money;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Payment extends Model
{
    public const METHODS = [
        'tmoney' => 'T-Money',
        'flooz' => 'Flooz (Moov Money)',
        'card' => 'Carte bancaire',
    ];

    protected $fillable = [
        'reference', 'user_id', 'business_id', 'package_id', 'amount', 'currency', 'provider', 'method',
        'status', 'provider_reference', 'payer_phone', 'payer_reference', 'checkout_url',
        'submitted_at', 'paid_at', 'verified_by', 'meta',
    ];

    protected function casts(): array
    {
        return [
            'status' => PaymentStatus::class,
            'amount' => 'integer',
            'submitted_at' => 'datetime',
            'paid_at' => 'datetime',
            'meta' => 'array',
        ];
    }

    public static function newReference(): string
    {
        return 'PAY'.now()->format('ymd').strtoupper(Str::random(8));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function booking(): HasOne
    {
        return $this->hasOne(Booking::class);
    }

    public function credit(): HasOne
    {
        return $this->hasOne(Credit::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function formattedAmount(): string
    {
        return Money::format($this->amount, $this->currency);
    }

    public function methodLabel(): ?string
    {
        return $this->method ? (self::METHODS[$this->method] ?? $this->method) : null;
    }
}
