<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Garden;
use App\Models\WeatherForecast;
use App\Services\WeatherService;

class FetchWeather extends Command
{
    protected $signature = 'weather:fetch';
    protected $description = 'Скачивает прогноз погоды и сохраняет в БД';

    public function handle(WeatherService $weatherService)
    {
        $gardens = Garden::whereNotNull('latitude')->get();

        foreach ($gardens as $garden) {
            try {
                $forecasts = $weatherService->getForecast($garden->latitude, $garden->longitude);
                
                foreach ($forecasts as $forecast) {
                    WeatherForecast::updateOrCreate(
                        [
                            'garden_id' => $garden->id,
                            'forecast_date' => $forecast->date
                        ],
                        [
                            'temp_max' => $forecast->temperatureMax,
                            'temp_min' => $forecast->temperatureMin,
                            'precipitation' => $forecast->precipitationSum,
                            'soil_moisture' => $forecast->soilMoisture,
                            'evapotranspiration' => $forecast->evapotranspiration,
                        ]
                    );
                }
                $this->info("Погода сохранена для огорода ID {$garden->id}");
            } catch (\Exception $e) {
                $this->error("Ошибка для огорода {$garden->id}: " . $e->getMessage());
            }
        }
    }
}