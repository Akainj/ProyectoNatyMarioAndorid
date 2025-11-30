<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MensajeController;

Route::get('/mensajes', [MensajeController::class, 'index']);
Route::post('/mensajes', [MensajeController::class, 'store']);