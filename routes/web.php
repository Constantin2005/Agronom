<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VkWebhookController;
Route::get('/', function () {
    return view('welcome');
});
//Route::post('/vk/webhook', [VkBot::class, 'handle']);



Route::post('/vk/webhook', [VkWebhookController::class, 'handle']); // URL и обработчик для ВК

Route::post('/max/webhook', [VkWebhookController::class, 'handle']); // URL и обработчик для ВК