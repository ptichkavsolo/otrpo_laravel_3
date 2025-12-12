<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConcertController;

// Главная страница — список концертов
Route::get('/', [ConcertController::class, 'index'])->name('concerts.index');

// Ресурсные маршруты для CRUD
Route::resource('concerts', ConcertController::class);

