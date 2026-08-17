<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\HistoryController;
use App\Http\Controllers\Api\HumanSupportController;
use App\Http\Controllers\Api\VisitController;

Route::post('/chat', ChatController::class);
Route::post('/history', HistoryController::class);
Route::post('/human', HumanSupportController::class);
Route::match(['get', 'post'], '/visits', VisitController::class);