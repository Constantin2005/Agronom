<?php

namespace App\Http\Controllers;

use App\Services\StateMachine;
use App\Services\StateMachineFactory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class VkWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $data = $request->all();

        // Подтверждение сервера
        if (isset($data['type']) && $data['type'] === 'confirmation'){
            return env('VK_CONFIRMATION_CODE');
        }

        // Проверка секретного ключа
        $secret = env('VK_SECRET_KEY');
        if ($secret && (!isset($data['secret'])|| $data['secret'] !==$secret)){
            return response('Forbidden', 403);
        }

        // Обработка нового сообщения
        if (isset($data['type']) && $data['type'] === 'message_new') {
            $message = $data['object']['message'];
            $text = $message['text'] ?? '';
            $peerID = $message['peer_id'];
            $vkId = abs($message['from_id']);
            //
           $payload = null;
            if (!empty($message['payload'])) {
                // Прилетает строкой JSON — декодируем в массив
                $decoded = json_decode($message['payload'], true);
                if (is_array($decoded)) {
                    $payload = $decoded;
                }
            }
            //Получаем геолокацию
            $geoData = null;
            if (isset($message['geo']['coordinates'])) {
                $geoData = $message['geo']['coordinates'];
            } elseif (!empty($message['attachments'])) {
                foreach ($message['attachments'] as $att) {
                    if ($att['type'] === 'location') {
                        $geoData = ['latitude' => $att['location']['latitude'], 'longitude' => $att['location']['longitude']];
                        break;
                    }
                }
            }


            // 1. Создаем Машину состояний через Фабрику
            $stateMachine = new StateMachine('VK', $peerID, $vkId, $text);
            $stateMachine->setPayload($payload);
            if ($geoData) {
                $stateMachine->setGeoData($geoData);
            }           
            // 2. ВЫЗЫВАЕМ handle()! Получаем текст и клавиатуру от нашего "Мозга"
            $results = $stateMachine->handle();

            // 3. Отправляем ответ в ВК (передаем текст и клавиатуру)
            foreach ($results as $result) {
                $this->sendMessage($peerID, $result['text'], $result['keyboard'] ?? null);
                
                // Небольшая пауза (100 мс), чтобы VK не склеивал сообщения и не выдавал ошибку Rate Limit
                usleep(100000); 
            }
        }
        
        return 'ok';
    }

    // Метод для отправки сообщений
    private function sendMessage(int $peerID, string $text, ?string $keyboard = null)
    {
        $params = [
            'peer_id' => $peerID,
            'message' => $text,
            'random_id' => rand(),
            'access_token' => env('VK_BOT_TOKEN'),
            'v' => '5.199',
        ];

        // Если клавиатура есть — добавляем её в запрос!
        if ($keyboard) {
            $params['keyboard'] = $keyboard;
        }

        Http::asForm()->post('https://api.vk.com/method/messages.send', $params);
    }
}