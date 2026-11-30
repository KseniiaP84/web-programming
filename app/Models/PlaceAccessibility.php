<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlaceAccessibility extends Model
{
    protected $table = 'place_accessibility';

    protected $fillable = [
        'place_id',
        'accessibility_feature_id',
        'is_available',
        'details',
    ];

    protected function casts(): array
    {
        return [
            'is_available' => 'boolean',
        ];
    }

    // Заклад, до якого належить характеристика
    public function place(): BelongsTo
    {
        return $this->belongsTo(Place::class);
    }

    // Характеристика доступності
    public function accessibilityFeature(): BelongsTo
    {
        return $this->belongsTo(AccessibilityFeature::class);
    }
}
