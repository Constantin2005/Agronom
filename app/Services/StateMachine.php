<?php
namespace App\Services;
use App\Models\User; // Подключаем БД
use App\Supports\AnswerMessage;
use App\Supports\CreateButtons;
use PhpParser\Node\Stmt\ElseIf_;

class StateMachine{
    private string $messanger;
    private int $userID;  //ID чата
    private int $peerID; // ID пользователя
    private string $text; // cодержит то, что написал пользователь
    private ?User $user=null;  //Табличка из бд
    private ?string $state = 'hello'; //Состояние пользователя
    private CreateButtons $buttons;  // хранение клавиатуры
    private ?string $geoData=null;
    private ?array $payload = null;

    //в конструкторе передаём информацию от пользователя
    public function __construct(string $messanger,int $peerID,int $userID, string $text) {
        $this->messanger=$messanger;
        $this->peerID=$peerID;
        $this->userID=$userID;
        $this->text=$text;
        $this->setInfo();     
        //Создаём кнопки нужного мессенджера
        $this->buttons = new CreateButtons($messanger); 
    }
    //===сеттеры и геттеры===
    public function setGeoData(string $geoData){
        $this->geoData=$geoData;
    }
    public function setPayload(?array $payload){
        $this->payload = $payload;
    }
    //=== Методы для получения данных из БД===
   protected function setInfo():void
    {
        // 1. Находим или создаём пользователя
        $this->user = User::firstOrCreate(['user_id'=>$this->userID]);
        
        // 2. Находим или СОЗДАЁМ чат для этого пользователя
        $chat = $this->user->vkchats()->firstOrCreate(
            ['peer_id' => $this->peerID], // Ищем по этому ID
            ['state' => 'hello']          // Если нет, создаём с состоянием 'hello'
        );
        
        // 3. Записываем актуальное состояние
        $this->state = $chat->state;
    }

    //Динамическая диспетчеризация, избавляюсь от swith
    public function handle(): array   
    {
         // Динамически формируем имя метода (например, 'processStart')
        $methodName = 'process' . ucfirst($this->state); // processHello

        if (method_exists($this, $methodName)) {
            // Вызываем метод и ВОЗВРАЩАЕМ его результат
            $result = $this->$methodName();
            
            // Если вернулся ОДИН ответ (например, ['text' => ..., 'keyboard' => ...])
            // Оборачиваем его в массив, чтобы контроллер всегда получал список
            if (isset($result['text'])) {
                return [$result];
            }
            return $result;
        }
       return ['text' => "Неизвестное состояние: {$this->state}", 'keyboard' => null];
    }

    // === ЛОГИКА ГРАФА (ОБЩАЯ ДЛЯ ВСЕХ МЕССЕНДЖЕРОВ) ===
        
        protected function processHello(): array
    {
        // Логика для состояния 'hello'
        $this->user->vkchats()->where('peer_id', $this->peerID)->update(['state'=>'start']);
        return [
            'text' => AnswerMessage::HELLO,
            'keyboard' => $this->buttons->keyboardStart // Берем клавиатуру 
        ];
    }

    protected function processStart(): array
    {
        // Логика для состояния start
        $this->user->vkchats()->where('peer_id', $this->peerID)->update(['state' => 'findLocation']);

        return [
            'text' => AnswerMessage::START,
            'keyboard' => $this->buttons->keyboardLocationIndication
        ];
    }
    protected function processFindLocation(): array{
        if ($this->text === 'Ввести адресс'){
            $this->user->vkchats()->where('peer_id', $this->peerID)->update(['state' => 'setAddress']);
            return [
            'text' => AnswerMessage::ENTERADDRESS,
            'keyboard' => ''
            ];
        }else{ //($this->text === 'Гелокация'), так как два варианта
             $this->user->vkchats()->where('peer_id', $this->peerID)->update(['state' => 'mainMenu']);
            return [
            'text' => AnswerMessage::MAINMENU,
            'keyboard' => $this->buttons->keyboardMenu
            ];
        }

    }
    protected function processSetAddress():array{
        //тут должно быть условие на корректность адресса;
        $this->user->gardens()->updateOrCreate(
            ['user_id' => $this->user->id], // или по другому признаку
            ['address' => $this->text,'name' => 'Огород 1']
        );  
        $this->user->vkchats()->where('peer_id', $this->peerID)->update(['state' => 'mainMenu']);
        return [
            [
                'text' => AnswerMessage::SETADDRESS, 
                'keyboard' => null // Первое сообщение без кнопок
            ],
            [
                'text' => AnswerMessage::MAINMENU, 
                'keyboard' => $this->buttons->keyboardMenu // Второе — с меню
            ]
        ];
    }
    protected function processMainMenu():array{
        switch($this->text){
            case ('К посадкам'):
                $this->user->vkchats()->where('peer_id', $this->peerID)->update(['state' => 'plantingMenu']);
                return [
                    'text' => AnswerMessage::PLANTINGMENU,
                    'keyboard' => $this->buttons->keyboardPlantingMenu
                ];
                
            case ('Указать адресс'):
                $this->user->vkchats()->where('peer_id', $this->peerID)->update(['state' => 'start']);
                return [
                    'text' => AnswerMessage::START,
                    'keyboard' => $this->buttons->keyboardStart// Берем клавиатуру
                ];
                   
            default:
                return [
                'text' => AnswerMessage::MAINMENU,
                'keyboard' => $this->buttons->keyboardMenu
                ];   
        }
    }
    protected function processPlantingMenu():array{
        switch($this->text){
            case ('Добавить посадки'):
                $this->user->vkchats()->where('peer_id', $this->peerID)->update(['state' => 'addPlanting']);
                return [
                    'text' => AnswerMessage::ADDPLANTING,
                    'keyboard' => $this->buttons->keyboardAddPlanting
                ];
                
            case ('Мои посадки'):
                $this->user->vkchats()->where('peer_id', $this->peerID)->update(['state' => 'start']);
                return [
                    'text' => AnswerMessage::START,
                    'keyboard' => $this->buttons->keyboardStart// Берем клавиатуру
                ];
  
            case ('Назад'):
                $this->user->vkchats()->where('peer_id', $this->peerID)->update(['state' => 'start']);
                return [
                    'text' => AnswerMessage::START,
                    'keyboard' => $this->buttons->keyboardStart// Берем клавиатуру
                ];
                     
            default:
                return [
                'text' => AnswerMessage::MAINMENU,
                'keyboard' => $this->buttons->keyboardMenu
                ];   
        }
    }

}