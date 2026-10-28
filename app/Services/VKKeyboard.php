<?php
namespace App\Services;

/*
// Если бы методы НЕ возвращали self, пришлось бы писать так:
$keyboard = new VkKeyboard();
$keyboard->text('Глина');
$keyboard->text('Песок');
$keyboard->text('Чернозем');
$json = $keyboard->toJson();

// Но благодаря возврату self, мы пишем так (как в Laravel):
$json = VkKeyboard::create()
    ->text('Глина')
    ->text('Песок')
    ->text('Чернозем')
    ->toJson();
*/
class VKKeyboard
{
    protected array $buttons = [];
    protected bool $oneTime = true;

    public static function create(): self
    {
        return new self();
    }

    // Метод для добавления кнопки
    public function text(string $label, string $color = 
    'secondary'): self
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
}