<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Période de fermeture du studio (jour férié, maintenance, événement privé…). */
class Blackout extends Model
{
    protected $fillable = ['starts_on', 'ends_on', 'reason'];

    protected function casts(): array
    {
        return ['starts_on' => 'date', 'ends_on' => 'date'];
    }
}
