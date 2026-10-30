<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;
    /**
     * Поля, которые можно заполнять через User::create() или $user->update()
     */
    protected $fillable = [
        'name',
        'user_id'
    ];

    /**
     * Приведение типов (Casts)
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

        /**
     * Связь: У Пользователя может быть много Огородов (HasMany)
     */
    public function gardens():HasMany{
        return $this->hasMany(Garden::class);
    }
    public function vkchats():HasMany{
        return $this->hasMany(Vkchat::class);
    }
}