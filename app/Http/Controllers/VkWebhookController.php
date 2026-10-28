<?php

namespace App\Http\Controllers;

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
            $vkId = $message['from_id'];

            // 1. Создаем Машину состояний через Фабрику
            $stateMachine = StateMachineFactory::createStateMachine('VK', $peerID, $vkId, $text);

            // 2. ВЫЗЫВАЕМ handle()! Получаем текст и клавиатуру от нашего "Мозга"
            $result = $stateMachine->handle();

            // 3. Отправляем ответ в ВК (передаем текст и клавиатуру)
            $this->sendMessage($peerID, $result['text'], $result['keyboard']);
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