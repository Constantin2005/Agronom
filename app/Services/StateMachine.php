<?php
namespace App\Services;
use App\Models\User; // Подключаем БД
use App\Supports\AnswerMessage;
use App\Supports\CreateButtons;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class StateMachine{
    private string $messanger;
    private int $userID;  //ID чата
    private int $peerID; // ID пользователя
    private string $text; // cодержит то, что написал пользователь
    private ?User $user=null;  //Табличка из бд
    private ?string $state = 'hello'; //Состояние пользователя
    private CreateButtons $buttons;  // хранение клавиатуры
    private ?array $geoData=null;
    private ?array $payload = null;

    private $tempCropName = null;
    private $tempDate = null;
    private $tempGroundType = null;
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
    public function setGeoData(?array $geoData){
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
    protected function setState(string $newState): void
    {
        $this->state = $newState;
        $this->user->vkchats()->where('peer_id', $this->peerID)->update(['state' => $newState]);
    }
    //запоминание огородов
    private function getSelectedGarden() {
        $gardenId = Cache::get("selected_garden_{$this->peerID}");
        $garden = $this->user->gardens()->find($gardenId);

        // Если огород не выбран или был удален, берем первый попавшийся
        if (!$garden) {
            return null;
        }
        return $garden;
    }

    // Вспомогательный метод для генерации текста со списком огородов
    private function getGardensText(): string
    {
        $gardens = $this->user->gardens()->orderBy('id')->get();
        if ($gardens->isEmpty()) {
            return AnswerMessage::NO_GARDENS;
        }
        $activeGarden = $this->getSelectedGarden();
        $activeId = $activeGarden ? $activeGarden->id : null;

        $text = "Ваши огороды:\n\n";
        foreach ($gardens as $index => $garden) {
            $marker = ($garden->id === $activeId) ? " ✅ (Текущий)" : "";
            $text .= ($index + 1) . ". {$garden->name} ({$garden->soil_type}){$marker}\n";
        }
        return $text;
    }

        // Новый метод: Отображение карточки посадки
    private function showPlantingCard($planting): array {
        $messangerKeyboard = \App\Services\KeyboardFactory::createKeyboard($this->messanger);
        $messangerKeyboard->text('⬅️ К списку', 'secondary');

        // Пока данных мало, выводим то, что есть.
        // В будущем сюда можно добавить расчет полива, погоду и т.д.
        $text = "🌱 Информация о посадке:\n\n"
              . "Культура: {$planting->name}\n"
              . "Дата посадки: {$planting->planted_at}\n"
              . "Место: {$planting->ground_type}\n\n"
              . "(Здесь в будущем будет информация об уходе и поливе)";

        return [
            'text' => $text,
            'keyboard' => $messangerKeyboard->toJson()
        ];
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
       return [['text' => "Неизвестное состояние: {$this->state}", 'keyboard' => null]];
    }

    // === ЛОГИКА ГРАФА (ОБЩАЯ ДЛЯ ВСЕХ МЕССЕНДЖЕРОВ) ===
        
      protected function processHello(): array {
        $this->setState('start');
        return [
            'text' => AnswerMessage::HELLO,
            'keyboard' => $this->buttons->keyboardStart
        ];
    }

    protected function processStart(): array {
        $this->setState('findLocation');
        return [
            'text' => AnswerMessage::START,
            'keyboard' => $this->buttons->keyboardLocationIndication
        ];
    }

    protected function processFindLocation(): array {
        // Если пользователь прислал геолокацию через ВК
        if ($this->geoData) {
            // Сохраняем координаты в кэш
            Cache::put("temp_garden_{$this->peerID}", [
                'latitude' => $this->geoData['latitude'],
                'longitude' => $this->geoData['longitude'],
            ], 3600); // Храним 1 час

            $this->setState('setGardenName');
            return [
                'text' => 'Координаты получены! ' . AnswerMessage::ENTER_GARDEN_NAME, 
                'keyboard' => ''
            ];
        }

        if ($this->text === 'Ввести адрес') {
            $this->setState('setAddress');
            return ['text' => AnswerMessage::ENTERADDRESS, 'keyboard' => $this->buttons->keyboardBack];
        } 
        
        if ($this->text === 'Ввести координаты') {
            $this->setState('setCoordinates');
            return ['text' => AnswerMessage::ENTER_COORDINATES, 'keyboard' => $this->buttons->keyboardBack];
        }

        return [
            'text' => 'Пожалуйста, выберите вариант на клавиатуре или отправьте геолокацию.',
            'keyboard' => $this->buttons->keyboardLocationIndication
        ];
    }

    protected function processSetAddress(): array {
        if ($this->text === 'Назад') {
            $this->setState('findLocation');
            return ['text' => AnswerMessage::START, 'keyboard' => $this->buttons->keyboardLocationIndication];
        }

        // Сохраняем текстовый адрес в кэш
        Cache::put("temp_garden_{$this->peerID}", [
            'address' => $this->text,
        ], 3600);

        $this->setState('setGardenName');
        return [
            'text' => AnswerMessage::ENTER_GARDEN_NAME,
            'keyboard' => ''
        ];
    }
        protected function processSetCoordinates(): array {
        if ($this->text === 'Назад') {
            $this->setState('findLocation');
            return ['text' => AnswerMessage::START, 'keyboard' => $this->buttons->keyboardLocationIndication];
        }

        // Убираем лишние пробелы по краям
        $input = trim($this->text);
        
        // Заменяем запятую на точку, если пользователь использовал русскую раскладку (например, 55,7558 37,6173)
        // И разбиваем строку по пробелам или запятым
        $input = str_replace(',', '.', $input); 
        $parts = preg_split('/[\s]+/', $input);

        // Если пользователь ввел два числа
        if (count($parts) >= 2) {
            // Приводим к числу с плавающей точкой (float)
            $lat = (float)$parts[0];
            $lon = (float)$parts[1];

            // Проверяем, что координаты в допустимых пределах
            if ($lat >= -90 && $lat <= 90 && $lon >= -180 && $lon <= 180 && $lat != 0 && $lon != 0) {
                
                // Сохраняем в кэш
                Cache::put("temp_garden_{$this->peerID}", [
                    'latitude' => $lat,
                    'longitude' => $lon,
                ], 3600);

                $this->setState('setGardenName');
                return [
                    'text' => '📍 Координаты получены! ' . AnswerMessage::ENTER_GARDEN_NAME,
                    'keyboard' => ''
                ];
            }
        }

        // Если формат неверный или вышли за пределы
        return [
            'text' => AnswerMessage::INVALID_COORDINATES,
            'keyboard' => $this->buttons->keyboardBack
        ];
    }
    protected function processSetGardenName(): array {
        $baseName = trim($this->text);
        $newName = $baseName;
        $counter = 1;
         // Проверяем в БД: если огород с таким именем уже есть у этого пользователя,
        // добавляем цифру в конце, пока не найдем уникальное имя.
        // Например: "Дача" -> "Дача 1" -> "Дача 2"
        // Достаем временные данные огорода из кэша
        while ($this->user->gardens()->where('name', $newName)->exists()){
            $newName = $baseName . '' . $counter;
            $counter++;
        }


        $tempGarden = Cache::get("temp_garden_{$this->peerID}", []);
        $tempGarden['name'] =  $newName;
        
        Cache::put("temp_garden_{$this->peerID}", $tempGarden, 3600);

        $this->setState('waitingSoil');

        // Сообщаем пользователю, под каким именем сохранён огород
        $message = "Огород сохранен под названием «{$newName}».\n\n" . AnswerMessage::CHOOSE_SOIL;

        return [
            'text' => $message,
            'keyboard' => $this->buttons->keyboardSoil
        ];
    }

    protected function processWaitingSoil(): array {
        $allowedSoils = ['Глинистая', 'Песчаная', 'Чернозем'];
        
        if (in_array($this->text, $allowedSoils)) {
            $gardenData = Cache::get("temp_garden_{$this->peerID}", []);
            
            // Формируем адрес-заглушку, если пользователь ввел координаты
            $address = $gardenData['address'] ?? null;
            if (!$address && isset($gardenData['latitude'], $gardenData['longitude'])) {
                $address = "Координаты: {$gardenData['latitude']}, {$gardenData['longitude']}";
            }
            if (!$address) {
                $address = 'Не указан';
            }

            // Сохраняем ОГОРОД в БД
            $newGarden = $this->user->gardens()->create([
                'name' => $gardenData['name'] ?? 'Мой огород',
                'soil_type' => $this->text,
                'address' => $address, // <-- Передаем сформированный адрес
                'latitude' => $gardenData['latitude'] ?? null,
                'longitude' => $gardenData['longitude'] ?? null,
            ]);

            Cache::put("selected_garden_{$this->peerID}", $newGarden->id, 86400);

            Cache::forget("temp_garden_{$this->peerID}");
            $this->setState('mainMenu');
            
            return [
                ['text' => AnswerMessage::GARDEN_SAVED, 'keyboard' => null],
                ['text' => "Вы в главном меню.\n🌱 Текущий огород: «{$newGarden->name}»\n\nВыберите действие:", 'keyboard' => $this->buttons->keyboardMenu]
            ];
        }

        return [
            'text' => 'Пожалуйста, выберите почву из предложенных вариантов.',
            'keyboard' => $this->buttons->keyboardSoil
        ];
    }

    protected function processMainMenu(): array {
        $garden = $this->getSelectedGarden();
        $gardenName = $garden ? $garden->name : null;
        
        $headerText = "Вы в главном меню.\n\n";
        if (!$garden) {
            $hasGardens = $this->user->gardens()->exists();
            if ($hasGardens) {
                $headerText .= AnswerMessage::NO_GARDEN_SELECTED;
            } else {
                $headerText .= "У вас пока нет огородов. Добавьте первый огород в меню «Мои огороды».";
            }
        } else {
            $headerText .= "🌱 Текущий огород: «{$gardenName}»\n";
        }
        $headerText .= "\nВыберите действие:";

        switch($this->text){
            case ('Мои огороды'):
                $this->setState('myGardens');
                return [
                    'text' => $this->getGardensText(),
                    'keyboard' => $this->buttons->keyboardMyGardens
                ];
                
            case ('К посадкам'):
                if (!$garden) {
                    return [
                        'text' => AnswerMessage::NEED_GARDEN_FIRST, 
                        'keyboard' => $this->buttons->keyboardMenu
                    ];
                }
                $this->setState('plantingMenu');
                return [
                    'text' => "Вы в меню посадок (Огород: 🌱 {$gardenName}).",
                    'keyboard' => $this->buttons->keyboardPlantingMenu
                ];
            default:
                return [
                    'text' => $headerText,
                    'keyboard' => $this->buttons->keyboardMenu
                ];   
        }
    }

    protected function processMyGardens(): array {
        if ($this->text === 'Добавить огород') {
            $this->setState('findLocation');
            return [
                'text' => AnswerMessage::ADD_GARDEN . "\n" . AnswerMessage::START,
                'keyboard' => $this->buttons->keyboardLocationIndication
            ];
        }
        // Обработка кнопки "Удалить"
        if ($this->text === 'Удалить огород') {
            $gardens = $this->user->gardens;
            if ($gardens->isEmpty()) {
                return ['text' => AnswerMessage::NO_GARDENS, 'keyboard' => $this->buttons->keyboardMyGardens];
            }

            $this->setState('deleteGarden');
            return [
                'text' => $this->getGardensText() . "\n\n" . AnswerMessage::DELETE_GARDEN_ASK,
                'keyboard' => $this->buttons->keyboardBack // Оставляем только кнопку "Назад", чтобы не путать
            ];
        }
        
        if ($this->text === 'Выбрать огород') {
            $gardens = $this->user->gardens;
            if ($gardens->isEmpty()) {
                return ['text' => AnswerMessage::NO_GARDENS, 'keyboard' => $this->buttons->keyboardMyGardens];
            }
            $this->setState('selectGarden');
            return [
                'text' => $this->getGardensText() . "\n\n" . AnswerMessage::SELECT_GARDEN_ASK, // <-- Текст приглашения
                'keyboard' => $this->buttons->keyboardBack
            ];
        }

        if ($this->text === 'Назад') {
            $this->setState('mainMenu');
            return [
                'text' => AnswerMessage::MAINMENU,
                'keyboard' => $this->buttons->keyboardMenu
            ];
        }

        // Вывод списка огородов
        $gardens = $this->user->gardens;
        if ($gardens->isEmpty()) {
            return ['text' => AnswerMessage::NO_GARDENS, 'keyboard' => $this->buttons->keyboardMyGardens];
        }

        $gardenList = "Ваши огороды:\n\n";
        foreach ($gardens as $index => $garden) {
            $gardenList .= ($index + 1) . ". {$garden->name} ({$garden->soil_type})\n";
        }

        return ['text' => $gardenList, 'keyboard' => $this->buttons->keyboardMyGardens];
    }
    protected function processDeleteGarden(): array {
        if ($this->text === 'Назад') {
            $this->setState('myGardens');
            return [
                'text' => $this->getGardensText(),
                'keyboard' => $this->buttons->keyboardMyGardens
            ];
        }

        // Проверяем, что ввели именно число
        if (is_numeric($this->text)) {
            $index = (int)$this->text - 1;
            $gardens = $this->user->gardens()->orderBy('id')->get();

            // Если огород с таким номером существует
            if (isset($gardens[$index])) {
                $gardenToDelete = $gardens[$index];
                $deletedName = $gardenToDelete->name;
                
                // Если удаляем АКТИВНЫЙ огород, сбрасываем кэш
                if (Cache::get("selected_garden_{$this->peerID}") == $gardenToDelete->id) {
                    Cache::forget("selected_garden_{$this->peerID}");
                }

                // Удаляем из БД (связанные посадки и прогнозы удалятся автоматически благодаря onDelete('cascade') в миграциях)
                $gardenToDelete->delete();

                $this->setState('myGardens');
                return [
                    ['text' => "🗑 Огород «{$deletedName}» успешно удалён!", 'keyboard' => null],
                    ['text' => $this->getGardensText(), 'keyboard' => $this->buttons->keyboardMyGardens]
                ];
            }
        }

        // Если ввели неверное число или текст
        return [
            'text' => AnswerMessage::DELETE_GARDEN_ERROR,
            'keyboard' => $this->buttons->keyboardBack
        ];
    }
    protected function processPlantingMenu(): array {
        $garden = $this->getSelectedGarden();
        
        // Дополнительная страховка: если огород пропал, не даем ничего делать
        if (!$garden) {
            $this->setState('mainMenu');
            return [
                'text' => AnswerMessage::NEED_GARDEN_FIRST,
                'keyboard' => $this->buttons->keyboardMenu
            ];
        }
        switch($this->text){
            case ('Добавить посадки'):
                // Очищаем кэш посадки перед началом
                Cache::forget("temp_planting_{$this->peerID}");
                
                $this->setState('addPlanting');
                return [
                    'text' => AnswerMessage::ADDPLANTING,
                    'keyboard' => $this->buttons->keyboardAddPlanting
                ];
            case ('Все посадки'):
                // Сбрасываем страницу пагинации на первую при входе в меню
                // Пагинация - разделение страницы большого объёма информации
                // на отдельные страницы для удобства восприятия и навигации
                Cache::put("plantings_page_{$this->peerID}", 1, 3600);
                $this->setState('allPlantings');
                return $this->processAllPlantings(); // Сразу вызываем нужный метод

            case ('Назад'):
                $this->setState('mainMenu');
                return $this->processMainMenu(); // <-- Вызываем главное меню для правильного текста
            default:
                return [
                    'text' => AnswerMessage::PLANTINGMENU,
                    'keyboard' => $this->buttons->keyboardPlantingMenu
                ];   
        }
    }

    protected function processAddPlanting(): array {
        switch($this->text){
            case ('Наименование посадки'):
                $this->setState('setCropName');
                return ['text' => AnswerMessage::ENTER_CROP_NAME, 'keyboard' => $this->buttons->keyboardBack];
            case ('Дата посадки'):
                $this->setState('dataPlanting');
                return ['text' => AnswerMessage::DATAPLANTING, 'keyboard' => $this->buttons->keyboardDateSelect];
            case ('Теплица/открытый грунт'):
                $this->setState('setGroundType');
                return ['text' => AnswerMessage::CHOOSE_GROUND, 'keyboard' => $this->buttons->keyboardGroundType];
            case ('Сохранить'):
                $data = Cache::get("temp_planting_{$this->peerID}", []);
                
                if (isset($data['name']) && isset($data['date']) && isset($data['ground'])) {
                    
                    // БЕРЕМ АКТИВНЫЙ ОГОРОД
                    $garden = $this->getSelectedGarden();
                    
                    if ($garden) {
                        $garden->plantings()->create([
                            'name' => $data['name'],
                            'planted_at' => $data['date'],
                            'ground_type' => $data['ground'],
                        ]);
                    }
                    
                    Cache::forget("temp_planting_{$this->peerID}");
                    $this->setState('plantingMenu');
                    
                    return [
                        ['text' => AnswerMessage::PLANTING_SAVED, 'keyboard' => null],
                        ['text' => AnswerMessage::PLANTINGMENU, 'keyboard' => $this->buttons->keyboardPlantingMenu]
                    ];
                }
                return [
                    'text' => AnswerMessage::PLANTING_ERROR,
                    'keyboard' => $this->buttons->keyboardAddPlanting
                ];
            case ('Назад'):
                $this->setState('plantingMenu');
                return [
                    'text' => AnswerMessage::PLANTINGMENU,
                    'keyboard' => $this->buttons->keyboardPlantingMenu
                ];
            default:
                $data = Cache::get("temp_planting_{$this->peerID}", []);
                $status = "Текущие данные:\n";
                $status .= "Название: " . ($data['name'] ?? '❌ не указано') . "\n";
                $status .= "Дата: " . ($data['date'] ?? '❌ не указана') . "\n";
                $status .= "Грунт: " . ($data['ground'] ?? '❌ не указан') . "\n\n" . AnswerMessage::ADDPLANTING;

                return [
                    'text' => $status,
                    'keyboard' => $this->buttons->keyboardAddPlanting
                ];   
        }
    }

    protected function processSetCropName(): array {
        if ($this->text === 'Назад') {
            $this->setState('addPlanting');
            return ['text' => AnswerMessage::ADDPLANTING, 'keyboard' => $this->buttons->keyboardAddPlanting];
        }

        $data = Cache::get("temp_planting_{$this->peerID}", []);
        $data['name'] = $this->text;
        Cache::put("temp_planting_{$this->peerID}", $data, 3600);
        
        $this->setState('addPlanting');
        return [
            ['text' => AnswerMessage::CROP_NAME_SAVED, 'keyboard' => null],
            ['text' => AnswerMessage::ADDPLANTING, 'keyboard' => $this->buttons->keyboardAddPlanting]
        ];
    }

    protected function processDataPlanting(): array {
        if ($this->text === 'Назад') {
            $this->setState('addPlanting');
            return ['text' => AnswerMessage::ADDPLANTING, 'keyboard' => $this->buttons->keyboardAddPlanting];
        }

        $date = null;

        if ($this->text === 'Сегодня') {
            $date = Carbon::today();
        } elseif ($this->text === 'Вчера') {
            $date = Carbon::yesterday();
        } elseif ($this->text === 'Ввести дату') {
            $this->setState('enterDateText');
            return ['text' => AnswerMessage::ENTER_DATE_TEXT, 'keyboard' => $this->buttons->keyboardBack];
        }

        if ($date) {
            $data = Cache::get("temp_planting_{$this->peerID}", []);
            $data['date'] = $date->format('Y-m-d');
            Cache::put("temp_planting_{$this->peerID}", $data, 3600);

            $this->setState('addPlanting');
            return [
                ['text' => AnswerMessage::DATE_SAVED, 'keyboard' => null],
                ['text' => AnswerMessage::ADDPLANTING, 'keyboard' => $this->buttons->keyboardAddPlanting]
            ];
        }

        return ['text' => AnswerMessage::DATAPLANTING, 'keyboard' => $this->buttons->keyboardDateSelect];
    }  

    protected function processEnterDateText(): array {
        if ($this->text === 'Назад') {
            $this->setState('dataPlanting');
            return ['text' => AnswerMessage::DATAPLANTING, 'keyboard' => $this->buttons->keyboardDateSelect];
        }

        try {
            $date = Carbon::parse($this->text);
            if ($date->isFuture()) {
                return ['text' => 'Дата не может быть в будущем. ' . AnswerMessage::INVALID_DATE, 'keyboard' => $this->buttons->keyboardBack];
            }

            $data = Cache::get("temp_planting_{$this->peerID}", []);
            $data['date'] = $date->format('Y-m-d');
            Cache::put("temp_planting_{$this->peerID}", $data, 3600);

            $this->setState('addPlanting');
            return [
                ['text' => AnswerMessage::DATE_SAVED, 'keyboard' => null],
                ['text' => AnswerMessage::ADDPLANTING, 'keyboard' => $this->buttons->keyboardAddPlanting]
            ];
        } catch (\Exception $e) {
            return ['text' => AnswerMessage::INVALID_DATE, 'keyboard' => $this->buttons->keyboardBack];
        }
    }

    protected function processSetGroundType(): array {
        if ($this->text === 'Назад') {
            $this->setState('addPlanting');
            return ['text' => AnswerMessage::ADDPLANTING, 'keyboard' => $this->buttons->keyboardAddPlanting];
        }

        if (in_array($this->text, ['Теплица', 'Открытый грунт'])) {
            $data = Cache::get("temp_planting_{$this->peerID}", []);
            $data['ground'] = $this->text;
            Cache::put("temp_planting_{$this->peerID}", $data, 3600);
            
            $this->setState('addPlanting');
            return [
                ['text' => AnswerMessage::GROUND_SAVED, 'keyboard' => null],
                ['text' => AnswerMessage::ADDPLANTING, 'keyboard' => $this->buttons->keyboardAddPlanting]
            ];
        }

        return ['text' => AnswerMessage::CHOOSE_GROUND, 'keyboard' => $this->buttons->keyboardGroundType];
    }

    protected function processAllPlantings(): array {
        // Проверяем и 'Назад', и 'В меню посадок' 
        if ($this->text === 'Назад' || $this->text === 'В меню посадок') {  // "Назад" срабатывает, когда в огороде нет посадок
            $this->setState('plantingMenu');
            Cache::forget("plantings_page_{$this->peerID}");
            return [
                'text' => AnswerMessage::PLANTINGMENU,
                'keyboard' => $this->buttons->keyboardPlantingMenu
            ];
        }

        // Берем активный огород
        $garden = $this->getSelectedGarden();
        if (!$garden) {
            return ['text' => "У вас нет огородов.", 'keyboard' => $this->buttons->keyboardPlantingMenu];
        }

        // Пагинация
        $page = Cache::get("plantings_page_{$this->peerID}", 1);
        if ($this->text === 'Вперед') { 
            $page++; 
            Cache::put("plantings_page_{$this->peerID}", $page, 3600); 
        } elseif ($this->text === 'Предыдущая') { 
            $page--; 
            Cache::put("plantings_page_{$this->peerID}", $page, 3600); 
        }

        // 4. Получаем посадки
        $allPlantings = $garden->plantings()->orderByDesc('created_at')->get();
        $total = $allPlantings->count();

        if ($total === 0) {
            return [
                'text' => "В огороде «{$garden->name}» пока нет посадок.",
                'keyboard' => $this->buttons->keyboardPlantingMenu
            ];
        }

        $perPage = 5;
        $offset = ($page - 1) * $perPage;
        $currentItems = $allPlantings->slice($offset, $perPage);

        //  ПРОВЕРКА: нажал ли пользователь на кнопку с названием посадки?
        // (Пропускаем, если пользователь нажал "К списку")
        if ($this->text !== '⬅️ К списку') {
            foreach ($currentItems as $item) {
                $buttonLabel = mb_substr($item->name, 0, 35);
                if ($this->text === $buttonLabel || $this->text === $item->name) {
                    return $this->showPlantingCard($item); // Показываем карточку
                }
            }
        }

        // Рендеринг списка (если не нажали на посадку)
        $text = "Посадки в огороде «{$garden->name}» (Страница {$page}):\n\n";
        foreach ($currentItems as $item) {
            $text .= "🌱 {$item->name} ({$item->ground_type}, {$item->planted_at})\n";
        }

        $messangerKeyboard = \App\Services\KeyboardFactory::createKeyboard($this->messanger);
        
        foreach ($currentItems as $item) {
            $label = mb_substr($item->name, 0, 35); 
            $messangerKeyboard->text($label, 'secondary');
        }

        if ($total > $perPage) {
            if ($page > 1) $messangerKeyboard->text('Предыдущая', 'primary');
            if ($offset + $perPage < $total) $messangerKeyboard->text('Вперед', 'primary');
        }

        $messangerKeyboard->text('В меню посадок', 'negative');

        return [
            'text' => $text,
            'keyboard' => $messangerKeyboard->toJson()
        ];
    }

    protected function processSelectGarden(): array {
        if ($this->text === 'Назад') {
            $this->setState('myGardens');
            return [
                'text' => $this->getGardensText(),
                'keyboard' => $this->buttons->keyboardMyGardens
            ];
        }

        if (is_numeric($this->text)) {
            $index = (int)$this->text - 1;
            $gardens = $this->user->gardens()->orderBy('id')->get();

            if (isset($gardens[$index])) {
                $garden = $gardens[$index];
                // Сохраняем ID выбранного огорода в кэш на сутки
                Cache::put("selected_garden_{$this->peerID}", $garden->id, 86400);

                $this->setState('mainMenu');
                return [
                    ['text' => "✅ Выбран огород: «{$garden->name}».", 'keyboard' => null],
                    $this->processMainMenu() // Сразу показываем главное меню с обновленным статусом
                ];
            }
        }

        // Если ввели неверное число или текст — выводим ошибку и показываем список снова
        return [
            'text' => "❌ Огород с таким номером не найден.\n\n" . $this->getGardensText() . "\n\n" . AnswerMessage::SELECT_GARDEN_ASK,
            'keyboard' => $this->buttons->keyboardBack
        ];
    }
    
}