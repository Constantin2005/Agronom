<?php
namespace App\Services;

use Override;

class VKStateMachine extends StateMachine{
    // переопределяем свойства родителя
    protected ?string $keyboardStart=null;
    protected ?string $keyboardSoil= null;

  
    public function __construct(int $peerID, int $vkID, string $text)
    {
        //Инициализируем клавиатуры ДО вызова родительского конструкора
        $this->keyboardStart = VKKeyboard::create()
            ->text('Глина', 'primary')
            ->text('Песок', 'primary')
            ->text('Чернозем', 'positive')
            ->toJson();
        $this->keyboardSoil = VKKeyboard::create()
            ->text('Огурцы', 'secondary')
            ->text('Помидоры', 'secondary')
            ->toJson();    
        parent::__construct($peerID, $vkID, $text);    
    }
}