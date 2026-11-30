<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Report extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id',
        'place_id',
        'description',
        'status',
        'moderator_comment',
    ];

    // Користувач, який створив повідомлення
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Заклад, якого стосується повідомлення
    public function place(): BelongsTo
    {
        return $this->belongsTo(Place::class);
    }
}
