<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Garden extends Model
{
    use HasFactory; // трейт, нужен для того, что бы создать тестовых пользователей

    protected $fillable = ['user_id', 'name', 'soil_type', 'latitude', 'longitude','address'];
    
        // Приводим координаты к числам
    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
    ];
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}