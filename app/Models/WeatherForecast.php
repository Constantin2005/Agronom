<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeatherForecast extends Model
{
    //
    protected $fillable = [
    'garden_id', 'forecast_date', 'temp_max', 'temp_min', 
    'precipitation', 'soil_moisture', 'evapotranspiration'
    ];
}
