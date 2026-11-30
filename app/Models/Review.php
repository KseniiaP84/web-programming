<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Review extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id',
        'place_id',
        'rating',
        'content',
    ];

    // Користувач, який залишив відгук
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Заклад, якого стосується відгук
    public function place(): BelongsTo
    {
        return $this->belongsTo(Place::class);
    }
}
