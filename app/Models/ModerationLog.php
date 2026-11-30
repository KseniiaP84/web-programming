<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ModerationLog extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'moderator_id',
        'place_id',
        'action',
        'comment',
    ];

    // Модератор, який виконав дію
    public function moderator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'moderator_id');
    }

    // Заклад, щодо якого виконано дію
    public function place(): BelongsTo
    {
        return $this->belongsTo(Place::class);
    }
}
