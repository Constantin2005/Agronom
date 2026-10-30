<?php
namespace App\Supports;

enum ButtonCommand: string
{
    case START          = 'start';
    case ENTER_ADDRESS  = 'enter_address';
    case OPEN_MENU      = 'open_menu';
}