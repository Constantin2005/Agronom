<?php
namespace App\Supports;
class AnswerMessage{
    /*
    === В данном классе прописыаются выводы бота в чаты
    === Данный класс является классом-хранилищем, своё нгаличе оправдывает 
    === разделением ответственности и чистотой кода
    === Для обращения к полям использовать ::
    */
    public const HELLO = 'Привет, я бот, нажмите старт ';
    public const START = 'Введите адресс огорода, или передайте свою геолокацию ';
    public const ENTERADDRESS = 'Введите адресс';
    public const SETADDRESS = 'Адресс получен';
    public const MAINMENU = 'А это меню';
    public const PLANTINGMENU = 'Меню посадок';
    public const ADDPLANTING = 'Добавим растение';
   // public const 
}