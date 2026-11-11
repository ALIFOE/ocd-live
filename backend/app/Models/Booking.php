<?php

namespace App\Models;

use App\Enums\BookingMode;
use App\Enums\BookingStatus;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Booking extends Model
{
    protected $fillable = [
        'reference', 'access_key', 'user_id', 'business_id', 'package_id', 'credit_id', 'payment_id',
        'mode', 'country', 'starts_at', 'ends_at', 'blocked_until', 'status', 'slot_lock',
        'hold_expires_at', 'products', 'notes', 'consent_recording_at', 'terms_accepted_at',
        'connection_test', 'connection_tested_at', 'validated_by', 'validated_at', 'refusal_reason',
        'cancelled_at', 'cancellation_reason', 'reminders_sent', 'admin_notes', 'source',
    ];

    protected $hidden = ['access_key', 'slot_lock'];

    protected function casts(): array
    {
        return [
            'mode' => BookingMode::class,
            'status' => BookingStatus::class,
            'starts_at' => 'immutable_datetime',
            'ends_at' => 'immutable_datetime',
            'blocked_until' => 'immutable_datetime',
            'hold_expires_at' => 'immutable_datetime',
            'consent_recording_at' => 'datetime',
            'terms_accepted_at' => 'datetime',
            'connection_tested_at' => 'datetime',
            'validated_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'connection_test' => 'array',
            'reminders_sent' => 'array',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'reference';
    }

    public static function newReference(): string
    {
        do {
            // Sans 0/O/1/I pour être dicté au téléphone sans erreur.
            $ref = 'OCD-'.collect(range(1, 6))
                ->map(fn () => '23456789ABCDEFGHJKLMNPQRSTUVWXYZ'[random_int(0, 31)])
                ->implode('');
        } while (static::where('reference', $ref)->exists());

        return $ref;
    }

    public static function newAccessKey(): string
    {
        return Str::random(40);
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

    public function credit(): BelongsTo
    {
        return $this->belongsTo(Credit::class);
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    public function validator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('starts_at', '>=', now())->orderBy('starts_at');
    }

    public function scopeScheduled(Builder $query): Builder
    {
        return $query->whereIn('status', BookingStatus::scheduled());
    }

    /* ----- Fuseau horaire : stockage UTC, affichage heure du studio ----- */

    public function localStart(): CarbonImmutable
    {
        return $this->starts_at->setTimezone(config('ocdlive.studio_timezone'));
    }

    public function localEnd(): CarbonImmutable
    {
        return $this->ends_at->setTimezone(config('ocdlive.studio_timezone'));
    }

    public function scheduleLabel(): string
    {
        $start = $this->localStart()->locale('fr');

        return ucfirst($start->translatedFormat('l j F Y')).' · '
            .$start->format('H\hi').' – '.$this->localEnd()->format('H\hi');
    }

    public function holdIsActive(): bool
    {
        return $this->status === BookingStatus::PendingPayment
            && $this->hold_expires_at !== null
            && $this->hold_expires_at->isFuture();
    }

    public function holdSecondsLeft(): int
    {
        return $this->holdIsActive() ? (int) now()->diffInSeconds($this->hold_expires_at, true) : 0;
    }

    public function needsPayment(): bool
    {
        return $this->status === BookingStatus::PendingPayment && $this->credit_id === null;
    }

    /** Lien de suivi sans connexion (envoyé par e-mail / WhatsApp). */
    public function trackingUrl(): string
    {
        return route('bookings.show', ['reference' => $this->reference, 'cle' => $this->access_key]);
    }

    public function connectionTestUrl(): string
    {
        return route('connection-test', ['reservation' => $this->reference, 'cle' => $this->access_key]);
    }

    public function canBeViewedWithKey(?string $key): bool
    {
        return is_string($key) && $key !== '' && hash_equals($this->access_key, $key);
    }

    public function countryName(): string
    {
        return config('ocdlive.countries.'.$this->country, $this->country);
    }

    public function modeLabel(): string
    {
        return $this->mode === BookingMode::Distance
            ? 'À distance depuis '.$this->countryName()
            : 'En présentiel au studio';
    }
}
