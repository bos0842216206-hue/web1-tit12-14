<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CardController;

Route::get('/', [CardController::class,'index'])->name('card.index');


Route::get('/hello', function () {
    return "Hello, nattawut!! ";
});

Route::get('/card/{to}/{from}/{wish}', [CardController::class, 'show'])->name('card.show');