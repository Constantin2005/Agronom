<?php
namespace App\Services;
use App\Services\StateMachine; 
use App\Services\VKStateMachine; 
use App\Services\MAXStateMachine; 
use InvalidArgumentException;
class StateMachineFactory{
    public static function createStateMachine(string $messenger,int $peerID, int $VkID,string $text):StateMachine{
        /*switch ($messenger){
            case 'VK':
                return new VKStateMachine($peerID, $VkID,  $text);
            case 'MAX':
                return new MAXStateMachine($peerID, $VkID,  $text);
            default:
                error_log("сообщение", 3, "/var/log/app.log");   
                throw new InvalidArgumentException("Unsupported messenger: $messenger");
        }*/
                //Используем крутую фичу Match Expression (Выражение сопоставления)
        return match ($messenger){
            'VK'=>new VKStateMachine($peerID, $VkID, $text),
            //'MAX' => new MaxStateMachine($peerID, $vkID, $text),
            default => throw new InvalidArgumentException("Unsupported messenger"),
        };
    }
}