<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Заклади, створені користувачем
    public function places(): HasMany
    {
        return $this->hasMany(Place::class);
    }

    // Відгуки користувача
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // Повідомлення про неточності
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    // Записи про дії модератора
    public function moderationLogs(): HasMany
    {
        return $this->hasMany(ModerationLog::class, 'moderator_id');
    }
}
