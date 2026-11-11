<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Credit */
class CreditResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'package' => new PackageResource($this->whenLoaded('package')),
            'sessions_total' => $this->sessions_total,
            'sessions_used' => $this->sessions_used,
            'remaining' => $this->remaining(),
            'usable' => $this->isUsable(),
            'expires_at' => $this->expires_at?->toIso8601ZuluString(),
        ];
    }
}
