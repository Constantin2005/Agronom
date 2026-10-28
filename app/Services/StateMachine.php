<?php
namespace App\Services;
use App\Models\User;
class StateMachine{
    protected int $vkID;  //ID чата
    protected int $peerID; // ID пользователя
    protected string $text; // cодержит то, что написал пользователь
    protected ?User $user=null;  //Табличка из бд
    protected ?string $state = 'start'; //Состояние пользователя

    //Дочерние классы будут хранить свои клавиатуры, 
    //так как различие между VK и MAX в данной фабрике в них.
    //Получаем "Фабрику состояний" 
    protected ?string $keyboardStart = null;
    protected ?string $keyboardSoil = null;

    //в конструкторе передаём информацию от пользователя
    public function __construct($peerID,int $vkID, string $text) {
        $this->peerID=$peerID;
        $this->vkID=$vkID;
        $this->text=$text;
        $this->setInfo();
    }

    protected function setInfo():void
    {
        //находим или создаём пользователя
        $this->user = User::firstOrCreate(['vk_id'=>$this->vkID]);
        $this->state = $this->user->vkchats->first()?->state ?? 'start'; //Проверяем на null. Оператор ?? (null coalescing) не спасает от ошибки чтения свойства у null (он спасает только если свойство существует, но равно null). По этому используем ?->

    }

    //Динамическая диспетчеризация, избавляюсь от swith
    public function handle(): array   
    {
         // Динамически формируем имя метода (например, 'processStart')
        $methodName = 'process' . ucfirst($this->state); // processStart

        if (method_exists($this, $methodName)) {
            // Вызываем метод и ВОЗВРАЩАЕМ его результат
            return $this->$methodName();
        }
       return ['text' => "Неизвестное состояние: {$this->state}", 'keyboard' => null];
    }

    // === ЛОГИКА ГРАФА (ОБЩАЯ ДЛЯ ВСЕХ МЕССЕНДЖЕРОВ) ===
        protected function processStart(): array
    {
        // Логика для состояния 'start'
        $this->user->vkchats()->where('peer_id', $this->peerID)->update(['state'=>'waiting_soil']);
        return [
            'text' => 'Привет! Я бот-садовод. Выбери тип почвы на своем участке:',
            'keyboard' => $this->keyboardStart // Берем клавиатуру 
            //из дочернего класса
        ];
    }

    protected function processWaitingSoil(): array
    {
        // Здесь мы в будущем сохраним $this->text (глину/песок) в огород.
        // А пока просто переведем в главное меню.
        $this->user->vkchats()->where('peer_id', $this->peerID)->update(['state' => 'main_menu']);

        return [
            'text' => "Вы выбрали: {$this->text}. Отлично, записал!",
            'keyboard' => $this->keyboardSoil
        ];
    }

}