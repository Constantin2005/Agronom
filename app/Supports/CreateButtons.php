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
    public ?string $keyboardSoil = null;
    public ?string $keyboardMenu = null;
    public ?string $keyboardMyGardens = null;
    public ?string $keyboardPlantingMenu = null;
    public ?string $keyboardAddPlanting = null;
    public ?string $keyboardDateSelect = null;
    public ?string $keyboardGroundType = null;
    public ?string $keyboardPagination = null;
    public ?string $keyboardBack = null;

    public function __construct(string $messanger) {
         $m = KeyboardFactory::createKeyboard($messanger);
        
        $this->keyboardStart = $m->text('Старт', 'positive')->toJson();

        $m = KeyboardFactory::createKeyboard($messanger);    
        $this->keyboardLocationIndication = $m
            ->text('Геолокация', 'secondary')
            ->text('Ввести адрес', 'secondary')
            ->toJson();

        $m = KeyboardFactory::createKeyboard($messanger);    
        $this->keyboardSoil = $m
            ->text('Глинистая', 'secondary')
            ->text('Песчаная', 'secondary')
            ->text('Чернозем', 'secondary')
            ->toJson();

        // Главное меню
        $m = KeyboardFactory::createKeyboard($messanger);    
        $this->keyboardMenu = $m
            ->text('Мои огороды', 'primary')
            ->text('К посадкам', 'secondary')
            ->toJson();

        // Меню огородов
        $m = KeyboardFactory::createKeyboard($messanger);    
        $this->keyboardMyGardens = $m
            ->text('Добавить огород', 'positive')
            ->text('Удалить огород', 'negative')
            ->text('Назад', 'secondary')
            ->toJson();
        
        $m = KeyboardFactory::createKeyboard($messanger);    
        $this->keyboardPlantingMenu = $m
            ->text('Добавить посадки', 'secondary')
            ->text('Все посадки', 'secondary')
            ->text('Назад', 'secondary')
            ->toJson();
       
        $m = KeyboardFactory::createKeyboard($messanger);    
        $this->keyboardAddPlanting = $m
            ->text('Наименование посадки', 'secondary')
            ->text('Дата посадки', 'secondary')
            ->text('Теплица/открытый грунт', 'secondary')
            ->text('Сохранить', 'positive')
            ->text('Назад', 'secondary')
            ->toJson();   

        $m = KeyboardFactory::createKeyboard($messanger);    
        $this->keyboardDateSelect = $m
            ->text('Сегодня', 'positive')
            ->text('Вчера', 'positive')
            ->text('Ввести дату', 'primary')
            ->text('Назад', 'secondary')
            ->toJson();        

        $m = KeyboardFactory::createKeyboard($messanger);    
        $this->keyboardGroundType = $m
            ->text('Теплица', 'secondary')
            ->text('Открытый грунт', 'secondary')
            ->text('Назад', 'secondary')
            ->toJson();   

        // Меню огородов
        $m = KeyboardFactory::createKeyboard($messanger);    
        $this->keyboardMyGardens = $m
            ->text('Выбрать огород', 'positive') 
            ->text('Добавить огород', 'primary')
            ->text('Удалить огород', 'negative')
            ->text('Назад', 'secondary')
            ->toJson();    
            
        $m = KeyboardFactory::createKeyboard($messanger);    
        $this->keyboardPagination = $m
            ->text('1', 'secondary')->text('2', 'secondary')
            ->text('3', 'secondary')->text('4', 'secondary')
            ->text('5', 'secondary')->text('Вперед', 'primary')
            ->text('Назад', 'secondary')
            ->toJson();
            
        // Универсальная кнопка "Назад"
        $m = KeyboardFactory::createKeyboard($messanger);    
        $this->keyboardBack = $m->text('Назад', 'secondary')->toJson();

        //Кнопка ввода координат
        $m = KeyboardFactory::createKeyboard($messanger);    
        $this->keyboardLocationIndication = $m
            ->text('Геолокация', 'secondary')
            ->text('Ввести адрес', 'secondary')
            ->text('Ввести координаты', 'secondary') // <-- ДОБАВИТЬ ЭТО
            ->toJson();
    }
}