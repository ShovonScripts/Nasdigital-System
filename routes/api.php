<?php

use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\FeatureCardsApiController;
use App\Http\Controllers\Api\FeaturesApiController;
use App\Http\Controllers\Api\HistoryController;
use App\Http\Controllers\Api\HumanSupportController;
use App\Http\Controllers\Api\SiteContentApiController;
use App\Http\Controllers\Api\VisitController;

Route::get('/site-content', SiteContentApiController::class);
Route::get('/features', FeaturesApiController::class);
Route::get('/feature-cards', FeatureCardsApiController::class);
Route::post('/contact', ContactController::class)->middleware('throttle:10,1');
Route::post('/chat', ChatController::class)->middleware('throttle:30,1');
Route::post('/history', HistoryController::class)->middleware('throttle:30,1');
Route::post('/human', HumanSupportController::class)->middleware('throttle:10,1');
Route::match(['get', 'post'], '/visits', VisitController::class);
