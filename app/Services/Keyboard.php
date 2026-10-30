<?php
namespace App\Services;

/*
// Если бы методы НЕ возвращали self, пришлось бы писать так:
$keyboard = new VkKeyboard();
$keyboard->text('Глина');
$keyboard->text('Песок');
$keyboard->text('Чернозем');
$json = $keyboard->toJson();

// Но благодаря возврату static, мы пишем так (как в Laravel):
$json = VkKeyboard::create()
    ->text('Глина')
    ->text('Песок')
    ->text('Чернозем')
    ->toJson();
*/
abstract class Keyboard
{
    protected array $buttons = [];
    protected bool $oneTime = true;

    public static function create(): static 
    {
        return new static ();
    }

    // Метод для добавления кнопки
    abstract public function text(string $label, string $color = 
    'secondary',?array $payload = null): self;
    abstract public function toJson(): string;
    abstract public function location(string $label = 'Отправить геолокацию'): self;
}