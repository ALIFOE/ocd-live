<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Business extends Model
{
    protected $fillable = [
        'user_id', 'name', 'activity', 'description', 'address', 'city', 'country',
        'public_phone', 'whatsapp', 'socials', 'logo_path',
    ];

    protected function casts(): array
    {
        return ['socials' => 'array'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function countryName(): string
    {
        return config('ocdlive.countries.'.$this->country, $this->country);
    }
}
