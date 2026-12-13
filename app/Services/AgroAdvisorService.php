<?php

namespace App\Services;

use App\Models\Garden;
use App\Models\WeatherForecast; // <-- Используем МОДЕЛЬ, а не DTO

class AgroAdvisorService
{
    public function getAdvice(Garden $garden, WeatherForecast $today, ?WeatherForecast $tomorrow, string $timeOfDay): array
    {
        $advices = [];

        // --- ПРАВИЛО 1: ПОЛИВ ---
        // Используем названия колонок из БД (evapotranspiration, precipitation)
        $waterLoss = ($today->evapotranspiration ?? 0) - ($today->precipitation ?? 0);
        
        if ($waterLoss > 3.0) { 
            if ($tomorrow && $tomorrow->precipitation > 5) {
                $advices[] = "💧 Поливать сегодня не нужно. Завтра ожидается дождь.";
            } else {
                $advices[] = "💧 Рекомендуется полить растения. Почва теряет влагу.";
            }
        } elseif ($today->precipitation > 5) {
            $advices[] = "🌧 Сегодня хороший дождь ({$today->precipitation} мм). Полив отменяется!";
        }

        // Получаем посадки с информацией о культурах
        $plantings = $garden->plantings()->with('crop')->get();

        // --- ПРАВИЛО 2: АНАЛИЗ ТЕМПЕРАТУР ---
        if ($timeOfDay === 'morning') { 
            
            // 2.1 ЗАМОРОЗКИ
            if ($today->temp_min <= 3) {
                $needHelpNames = [];
                $dangerNames = [];

                foreach ($plantings as $planting) {
                    if ($planting->ground_type === 'Открытый грунт' && $planting->crop) {
                        $minTemp = $today->temp_min;
                        
                        if ($minTemp <= $planting->crop->frost_resistance) {
                            $dangerNames[] = $planting->name; // Погибнет
                        } elseif ($minTemp <= $planting->crop->temperature_for_covering) {
                            $needHelpNames[] = $planting->name; // Выживет, но нужно укрыть
                        }
                    }
                }

                if (!empty($dangerNames)) {
                    $names = implode(', ', $dangerNames);
                    $advices[] = "🥶 КРИТИЧЕСКИЕ ЗАМОРОЗКИ! Растения ({$names}) могут погибнуть. Срочно укройте или перенесите в тепло.";
                }
                if (!empty($needHelpNames)) {
                    $names = implode(', ', $needHelpNames);
                    $advices[] = "❄️ Ожидается похолодание. Рекомендуется укрыть на ночь: {$names}.";
                }
            }

            // 2.2 ЖАРА
            if ($today->temp_max >= 25) {
                $heatDangerNames = [];
                foreach ($plantings as $planting) {
                    if ($planting->crop && $today->temp_max >= $planting->crop->heat_resistance) {
                        $heatDangerNames[] = $planting->name;
                    }
                }
                if (!empty($heatDangerNames)) {
                    $names = implode(', ', $heatDangerNames);
                    $advices[] = "🔥 Ожидается экстремальная жара (до {$today->temp_max}°C). Растения ({$names}) могут пострадать. Обеспечьте притенение и обильный полив.";
                }
            }
        }

        if (empty($advices)) {
            $advices[] = "🌱 Отличная погода! Специальных действий по уходу не требуется.";
        }

        return $advices;
    }
}