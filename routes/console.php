<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');



// Ночью в 03:00 скачиваем свежий прогноз и кладем в БД
Schedule::command('weather:fetch')->dailyAt('03:00');

// Утром в 08:00 отправляем советы
Schedule::command('agro:notify morning')->dailyAt('08:00');

// Вечером в 20:00 отправляем советы
Schedule::command('agro:notify evening')->dailyAt('20:00');