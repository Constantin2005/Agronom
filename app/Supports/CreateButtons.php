<?php
namespace App\Supports;


use App\Services\KeyboardFactory;


class CreateButtons {
    /*
    === В данном классе проектируются кнопки для различных состояний
    === Класс использует вариацию простой фабрики, что позволяет работать
    === создавать клавиатуры для различных мессанджеров 
    */
    public ?string $keyboardStart = null;
    public ?string $keyboardLocationIndication = null;
    public ?string $keyboardLocation = null;
    public ?string $keyboardMenu = null;
    public ?string $keyboardPlantingMenu = null;
    public ?string $keyboardAddPlanting = null;
    public function __construct( string $messanger) {
        $messangerKeyboard = KeyboardFactory::createKeyboard($messanger);
        $this->keyboardStart = $messangerKeyboard
            ->text('Старт', 'positive', ['command' => ButtonCommand::START->value])
            ->toJson();

        // пересоздаём объект, что бы очистить его
        $messangerKeyboard = KeyboardFactory::createKeyboard($messanger);    
        $this->keyboardLocationIndication = $messangerKeyboard
            ->text('Гелокация', 'secondary')
            ->text('Ввести адресс', 'secondary')
            ->toJson();

        $messangerKeyboard = KeyboardFactory::createKeyboard($messanger);    
        $this->keyboardMenu = $messangerKeyboard
            ->text('К посадкам', 'secondary')
            ->text('Указать адресс', 'secondary')
            ->text('Мои огороды', 'secondary')
            ->toJson();
        
        $messangerKeyboard = KeyboardFactory::createKeyboard($messanger);    
        $this->keyboardPlantingMenu = $messangerKeyboard
            ->text('Добавить посадки', 'secondary')
            ->text('Мои посадки', 'secondary')
            ->text('Назад', 'secondary')
            ->toJson();
       
        $messangerKeyboard = KeyboardFactory::createKeyboard($messanger);    
        $this->keyboardAddPlanting = $messangerKeyboard
            ->text('Дата посадки', 'secondary')
            ->text('Наименование посадки', 'secondary')
            ->text('Назад', 'secondary')
            ->text('Теплица/открытый грунт', 'secondary')
            ->toJson();    
    }
    
}