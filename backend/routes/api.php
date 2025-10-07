<?php

use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

Route::get('/todo', [TodoController::class, 'index']);
Route::put('/todo/{todo}', [TodoController::class, 'update']);
Route::post('/todo', [TodoController::class, 'store']);
