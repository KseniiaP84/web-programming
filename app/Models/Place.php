<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Place extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'name',
        'address',
        'city',
        'accessibility_description',
        'status',
    ];

    // Користувач, який створив заклад
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Категорія закладу
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Відгуки про заклад
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // Повідомлення про неточності закладу
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    // Записи модерації закладу
    public function moderationLogs(): HasMany
    {
        return $this->hasMany(ModerationLog::class);
    }

    // Характеристики доступності (зв'язок багато-до-багатьох)
    public function accessibilityFeatures(): BelongsToMany
    {
        return $this->belongsToMany(
            AccessibilityFeature::class,
            'place_accessibility'
        )->withPivot('is_available', 'details')
            ->withTimestamps();
    }
}
