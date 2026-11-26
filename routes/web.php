<?php

use App\Http\Controllers\ChatbotController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('sabibu-financial', [
        'copy' => config('sabibu.translations.en'),
        'translations' => config('sabibu.translations'),
        'chatbot' => config('sabibu.chatbot'),
    ]);
})->name('home');

Route::post('/chatbot/message', [ChatbotController::class, 'message'])
    ->middleware('throttle:20,1')
    ->name('chatbot.message');
