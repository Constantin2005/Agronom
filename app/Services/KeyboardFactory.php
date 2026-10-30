<?php
namespace App\Services;

use InvalidArgumentException;
class KeyboardFactory{
    public static function createKeyboard(string $messenger):Keyboard{
    /*
    === Класс фабрика для создания кнопок для любого мессанджера
    === Использует класс родитель, для изменённой реализации 
    === паттерна "Простая Фабрика"
    */
                //Используем крутую фичу Match Expression (Выражение сопоставления)
        return match ($messenger){
            'VK'=>new VKKeyboard(),
            //'MAX' => new MAXKeyboard(),
            default => throw new InvalidArgumentException("Unsupported messenger"),
        };
    }
}