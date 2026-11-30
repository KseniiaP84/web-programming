<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class AccessibilityFeature extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name',
        'description',
    ];

    // Заклади, у яких перевіряється ця характеристика
    public function places(): BelongsToMany
    {
        return $this->belongsToMany(
            Place::class,
            'place_accessibility'
        )->withPivot('is_available', 'details')
            ->withTimestamps();
    }
}
