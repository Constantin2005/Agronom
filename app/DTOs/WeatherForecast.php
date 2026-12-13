<?php
namespace App\DTOs;

class WeatherForecast
{
    public function __construct(
        public readonly float $temperatureMax, // Максимальная температура за день
        public readonly float $temperatureMin, // Минимальная температура
        public readonly float $precipitationSum, // Сумма осадков за день (мм)
        public readonly float $evapotranspiration, // Эвапотранспирация (мм)
        public readonly ?float $soilMoisture, // Влажность почвы (если есть)
        public readonly ?int $weather_code, 
        public readonly ?float $soil_temperature, // Дата прогноза
        public readonly string $date, // Дата прогноза
        
    )
    {}
}