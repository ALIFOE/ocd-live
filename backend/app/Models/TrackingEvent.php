<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/** Journal comportemental, base du futur fil « Découvrir » (section 6). */
class TrackingEvent extends Model
{
    public const UPDATED_AT = null;

    protected $table = 'events';

    protected $fillable = ['user_id', 'session_id', 'type', 'subject_type', 'subject_id', 'properties', 'channel'];

    protected function casts(): array
    {
        return ['properties' => 'array', 'created_at' => 'datetime'];
    }

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }
}
