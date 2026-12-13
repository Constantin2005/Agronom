<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Garden;
use App\Models\WeatherForecast;
use App\Services\AgroAdvisorService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendAgroNotifications extends Command
{
    protected $signature = 'agro:notify {time_of_day=morning}';
    protected $description = 'Отправляет умные советы по уходу за огородом';

    public function handle(AgroAdvisorService $advisor)
    {
        $timeOfDay = $this->argument('time_of_day');
        $todayDate = Carbon::today()->toDateString();
        $tomorrowDate = Carbon::tomorrow()->toDateString();

        $this->info("Ищем прогноз на дату: {$todayDate}");

        // Ищем огороды, у которых есть прогноз на сегодня
        $gardens = Garden::whereHas('forecasts', function($q) use ($todayDate) {
            $q->where('forecast_date', $todayDate);
        })->with(['user.vkchats', 'forecasts' => function($q) use ($todayDate, $tomorrowDate) {
            $q->whereIn('forecast_date', [$todayDate, $tomorrowDate]);
        }])->get();

        $this->info("Найдено огородов с погодой: " . $gardens->count());

        if ($gardens->isEmpty()) {
            $this->error("Уведомления не отправлены, так как нет огородов с погодой на сегодня.");
            return;
        }

        foreach ($gardens as $garden) {
            $today = $garden->forecasts->where('forecast_date', $todayDate)->first();
            $tomorrow = $garden->forecasts->where('forecast_date', $tomorrowDate)->first();

            $advices = $advisor->getAdvice($garden, $today, $tomorrow, $timeOfDay);
            $greeting = $timeOfDay === 'morning' ? '☀️ Доброе утро!' : '🌙 Добрый вечер!';
            $text = "{$greeting}\nОгород «{$garden->name}»:\n\n" . implode("\n", $advices);

            $chatsCount = $garden->user->vkchats->count();
            $this->info("Огород: {$garden->name}. Привязанных чатов ВК: {$chatsCount}");

            foreach ($garden->user->vkchats as $chat) {
                $this->sendVkMessage($chat->peer_id, $text);
                $this->info("Сообщение отправлено на peer_id: {$chat->peer_id}");
                usleep(200000);
            }
        }
    }

    private function sendVkMessage(int $peerID, string $text)
    {
        Http::asForm()->post('https://api.vk.com/method/messages.send', [
            'peer_id' => $peerID,
            'message' => $text,
            'random_id' => rand(),
            'access_token' => env('VK_BOT_TOKEN'),
            'v' => '5.199',
        ]);
    }
}