<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DetectionController;

Route::get('/', [DetectionController::class, 'home'])->name('home');
Route::get('/detection', [DetectionController::class, 'index'])->name('detection');
Route::post('/detection', [DetectionController::class, 'store'])->name('detection.store');
Route::get('/library', [DetectionController::class, 'library'])->name('library');
Route::get('/about', [DetectionController::class, 'about'])->name('about');