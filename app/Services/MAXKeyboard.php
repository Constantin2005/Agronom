<?php
namespace App\Services;
class MAXKeyboard extends Keyboard{
    /*
    === Класс создаёт реализацию кнопок для мессенджера MAX
    === Использует класс родитель, для изменённой реализации 
    === паттерна "Фабричный метод"
    */
    public function text(string $label, string $color = 
    'secondary',?array $payload = null): self
    {
        $this->buttons[] = [[
            'action'=>[
                'type'=>'text',
                'label'=> $label,
            ],'color'=>$color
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
    public function location(string $label = 'Отправить геолокацию'): self{
        return $this;
    }
}