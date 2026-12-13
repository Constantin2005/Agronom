<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Planting extends Model
{
    protected $fillable = ['garden_id', 'name', 'planted_at', 'ground_type'];

    // Связь: посадка принадлежит огороду
    public function garden(): BelongsTo
    {
        return $this->belongsTo(Garden::class);
    }
    public function crop() 
    { 
        return $this->belongsTo(Crop::class); 
    }
}
