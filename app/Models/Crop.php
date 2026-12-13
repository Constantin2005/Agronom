<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Crop extends Model
{
    protected $fillable = [
        'name', 
        'kc_coefficient', 
        'frost_resistance', 
        'heat_resistance', 
        'temperature_for_covering'
    ];

    protected $casts = [
        'kc_coefficient' => 'float',
    ];
}
