<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
    public function forecasts(): HasMany {
        return $this->hasMany(WeatherForecast::class);
    }
    public function plantings(): HasMany
    {
        return $this->hasMany(Planting::class);
    }
}