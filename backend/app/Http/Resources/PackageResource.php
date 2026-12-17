<?php

namespace App\Http\Resources;

use App\Support\Money;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Package */
class PackageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->name,
            'tagline' => $this->tagline,
            'description' => $this->description,
            'sessions_count' => $this->sessions_count,
            'price' => $this->price,
            'currency' => $this->currency,
            'price_label' => $this->formattedPrice(),
            'unit_price_label' => $this->sessions_count > 1 ? Money::format($this->unitPrice(), $this->currency).' / participation' : null,
            'validity_days' => $this->validity_days,
            'modes' => $this->modes,
            'features' => $this->features ?? [],
            'includes_announcement' => $this->includes_announcement,
            'is_featured' => $this->is_featured,
        ];
    }
}
