<?php
 namespace App\Services;

use App\DTOs\WeatherForecast;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class WeatherService
{
    private string $baseUrl = 'https://api.open-meteo.com/v1/forecast';

    /**
     * Получение прогноза на 7 дней
     */
    public function getForecast(float $latitude, float $longitude): array
    {
        // Кэшируем на 1 час (3600 секунд), чтобы не спамить API
        $cacheKey = "weather_{$latitude}_{$longitude}";

        return Cache::remember($cacheKey, 3600, function () use ($latitude, $longitude) {
        $response = Http::get($this->baseUrl, [
            'latitude' => $latitude,
            'longitude' => $longitude,
            
            // ОБНОВЛЕННЫЙ СПИСОК ПАРАМЕТРОВ
            'daily' => 'temperature_2m_max,temperature_2m_min,precipitation_sum,et0_fao_evapotranspiration,weather_code',
            'hourly' => 'temperature_2m,relative_humidity_2m,soil_moisture_9_27cm,soil_temperature_6cm,wind_speed_10m',
            
            'timezone' => 'auto',
            'forecast_days' => 7,
        ]);
            if ($response->failed()) {
                Log::error('Weather API failed', ['response' => $response->body()]);
                throw new \Exception('Не удалось получить прогноз погоды');
            }

            $data = $response->json();
            $forecasts = [];

            // Парсим ежедневные данные
            foreach ($data['daily']['time'] as $index => $date) {
                $forecasts[] = new WeatherForecast(
                    temperatureMax: $data['daily']['temperature_2m_max'][$index],
                    temperatureMin: $data['daily']['temperature_2m_min'][$index],
                    precipitationSum: $data['daily']['precipitation_sum'][$index],
                    evapotranspiration: $data['daily']['et0_fao_evapotranspiration'][$index], //Эвапотранспирация (ET0): et0_fao_evapotranspiration — эталонное испарение по FAO. Ключевой параметр для расчета водного баланса.
                    soilMoisture: $data['hourly']['soil_moisture_9_27cm'][($index * 24)+12] ?? null, // Берём значение на полдень Влажность почвы на разных глубинах: 
                    weather_code: $data['daily']['weather_code'][$index] ?? null,
                    soil_temperature: $data['hourly']['soil_temperature_6cm'][($index * 24)+12] ?? null,
                    date: $date
                );
            }

            return $forecasts;
        });
    }
}