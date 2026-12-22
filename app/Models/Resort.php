<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resort extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_featured' => 'boolean',
        'price_per_night' => 'integer',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function getAmenitiesListAttribute(): array
    {
        if (!$this->amenities) return [];
        return array_values(array_filter(array_map('trim', explode(',', $this->amenities))));
    }
}
