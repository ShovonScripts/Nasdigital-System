<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ConversationController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HumanRequestController;
use App\Http\Controllers\Admin\KnowledgeController;
use App\Http\Controllers\Admin\VisitorController;
use Illuminate\Support\Facades\Route;

// Public site (React SPA shell)
Route::get('/', function () {
    return view('app');
})->name('home');

// SEO files
Route::get('/robots.txt', function () {
    return response()->view('seo.robots')->header('Content-Type', 'text/plain');
});
Route::get('/sitemap.xml', function () {
    return response()->view('seo.sitemap')->header('Content-Type', 'application/xml');
});

// Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AuthController::class, 'login']);
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::resource('knowledge', KnowledgeController::class)->except(['show']);
        Route::get('visitors', [VisitorController::class, 'index'])->name('visitors.index');
        Route::get('visitors/{visitor}', [VisitorController::class, 'show'])->name('visitors.show');

        Route::get('conversations', [ConversationController::class, 'index'])->name('conversations.index');
        Route::get('conversations/{conversation}', [ConversationController::class, 'show'])->name('conversations.show');

        Route::get('human-requests', [HumanRequestController::class, 'index'])->name('human-requests.index');
        Route::patch('human-requests/{humanRequest}', [HumanRequestController::class, 'update'])->name('human-requests.update');
    });
});