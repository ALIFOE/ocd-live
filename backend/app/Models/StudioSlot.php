<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Gabarit hebdomadaire : « le mardi à 14:00, le studio est réservable ». */
class StudioSlot extends Model
{
    public const WEEKDAYS = [
        1 => 'Lundi', 2 => 'Mardi', 3 => 'Mercredi', 4 => 'Jeudi',
        5 => 'Vendredi', 6 => 'Samedi', 7 => 'Dimanche',
    ];

    protected $fillable = ['weekday', 'start_time', 'is_active'];

    protected function casts(): array
    {
        return ['weekday' => 'integer', 'is_active' => 'boolean'];
    }
}
