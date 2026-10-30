<?php
namespace App\Services;

use Override;

class VKKeyboard extends Keyboard
{
    /*
    === Класс создаёт реализацию кнопок для мессенджера ВК
    === Использует класс родитель, для изменённой реализации 
    === паттерна "Фабричный метод"
    */
    // Метод для добавления кнопки
    public function text(string $label, string $color = 
    'secondary',?array $payload = null): self
    {
        $action = [
            'type'  => 'text',
            'label' => $label,
        ];

        if ($payload !== null) {
            // VK требует именно JSON-строку
            $action['payload'] = json_encode($payload, JSON_UNESCAPED_UNICODE);
        }

        $this->buttons[] = [[
            'action' => $action,
            'color'  => $color,
        ]];
        return $this;
    }
    public function toJson(): string
    {
        return json_encode([
            'one_time'=> $this->oneTime,
            'buttons' => $this->buttons,
        ], JSON_UNESCAPED_UNICODE);
    }
    public function location(string $label = 'Отправить геолокацию'): self
    {
        $this->buttons[] = [[
            'action' => [
                'type' => 'location', // Специальный тип кнопки ВК
                'label' => $label,
            ]
            // У кнопки геолокации нет цвета
        ]];
        return $this;
    }
}