<?php
use NaggaDIM\LaravelMaxBot\MaxBotRouter;
use App\MaxBot\Listeners\Command\StartCommandListener;


/** @var MaxBotRouter $router */
$router->registerCommand(StartCommandListener::class);