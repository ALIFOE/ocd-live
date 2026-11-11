<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Chaque notification d'agrégateur est enregistrée une seule fois (idempotence). */
class WebhookEvent extends Model
{
    protected $fillable = ['provider', 'event_key', 'payload', 'result', 'processed_at'];

    protected function casts(): array
    {
        return ['payload' => 'array', 'processed_at' => 'datetime'];
    }
}
