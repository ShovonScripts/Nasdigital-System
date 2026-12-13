<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\ConversationController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FeatureCardController;
use App\Http\Controllers\Admin\FeaturesController;
use App\Http\Controllers\Admin\HumanRequestController;
use App\Http\Controllers\Admin\KnowledgeController;
use App\Http\Controllers\Admin\SiteContentController;
use App\Http\Controllers\Admin\SiteSettingsController;
use App\Http\Controllers\Admin\VisitorController;
use Illuminate\Support\Facades\Route;

// Public site (React SPA shell)
Route::get('/', function () {
    return view('features');
})->name('home');

// Full details page (unchanged, moved from the root)
Route::get('/details', function () {
    return view('app');
})->name('details');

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
            Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1');
        });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::resource('knowledge', KnowledgeController::class)->except(['show']);
        Route::post('knowledge/{knowledge}/move', [KnowledgeController::class, 'move'])->name('knowledge.move');

        Route::get('site-content', [SiteContentController::class, 'redirectToHero'])->name('site-content.index');
        Route::get('site-content/hero', [SiteContentController::class, 'hero'])->name('site-content.hero');
        Route::post('site-content/hero', [SiteContentController::class, 'updateHero'])->name('site-content.hero.update');
        Route::get('site-content/socials', [SiteContentController::class, 'socials'])->name('site-content.socials');
        Route::post('site-content/socials', [SiteContentController::class, 'updateSocials'])->name('site-content.socials.update');
        Route::get('site-content/coffee', [SiteContentController::class, 'coffee'])->name('site-content.coffee');
        Route::post('site-content/coffee', [SiteContentController::class, 'updateCoffee'])->name('site-content.coffee.update');
        Route::post('site-content/sections', [SiteContentController::class, 'updateSections'])->name('site-content.sections.update');
        Route::get('site-content/links', [SiteContentController::class, 'indexLinks'])->name('site-content.links.index');
        Route::get('site-content/links/create', [SiteContentController::class, 'createLink'])->name('site-content.links.create');
        Route::post('site-content/links', [SiteContentController::class, 'storeLink'])->name('site-content.links.store');
        Route::get('site-content/links/{siteLink}/edit', [SiteContentController::class, 'editLink'])->name('site-content.links.edit');
        Route::put('site-content/links/{siteLink}', [SiteContentController::class, 'updateLink'])->name('site-content.links.update');
        Route::delete('site-content/links/{siteLink}', [SiteContentController::class, 'destroyLink'])->name('site-content.links.destroy');
        Route::post('site-content/links/{siteLink}/move', [SiteContentController::class, 'moveLink'])->name('site-content.links.move');
        Route::post('site-content/links/{siteLink}/toggle', [SiteContentController::class, 'toggleLink'])->name('site-content.links.toggle');
        Route::get('site-settings', [SiteSettingsController::class, 'edit'])->name('site-settings.edit');
        Route::post('site-settings', [SiteSettingsController::class, 'update'])->name('site-settings.update');
        Route::get('features', [FeaturesController::class, 'edit'])->name('features.edit');
        Route::post('features', [FeaturesController::class, 'update'])->name('features.update');
        Route::get('features/pills', [FeaturesController::class, 'pills'])->name('features.pills');
        Route::post('features/pills', [FeaturesController::class, 'updatePills'])->name('features.pills.update');
        Route::get('features/cards', [FeatureCardController::class, 'index'])->name('features.cards.index');
        Route::get('features/cards/create', [FeatureCardController::class, 'create'])->name('features.cards.create');
        Route::post('features/cards', [FeatureCardController::class, 'store'])->name('features.cards.store');
        Route::get('features/cards/{card}/edit', [FeatureCardController::class, 'edit'])->name('features.cards.edit');
        Route::put('features/cards/{card}', [FeatureCardController::class, 'update'])->name('features.cards.update');
        Route::delete('features/cards/{card}', [FeatureCardController::class, 'destroy'])->name('features.cards.destroy');
        Route::post('features/cards/{card}/move', [FeatureCardController::class, 'move'])->name('features.cards.move');
        Route::post('features/cards/{card}/toggle', [FeatureCardController::class, 'toggle'])->name('features.cards.toggle');
        Route::get('features/cards/settings', fn () => redirect()->route('admin.features.cards.index'))->name('features.cards.settings');
        Route::post('features/cards/settings', [FeatureCardController::class, 'settings'])->name('features.cards.settings.update');

        Route::get('contacts', [ContactController::class, 'index'])->name('contacts.index');
        Route::post('contacts/bulk', [ContactController::class, 'bulk'])->name('contacts.bulk');
        Route::get('contacts/{contact}', [ContactController::class, 'show'])->name('contacts.show');
        Route::patch('contacts/{contact}', [ContactController::class, 'update'])->name('contacts.update');
        Route::post('contacts/{contact}/reply', [ContactController::class, 'reply'])->name('contacts.reply');
        Route::delete('contacts/{contact}', [ContactController::class, 'destroy'])->name('contacts.destroy');

        Route::get('visitors', [VisitorController::class, 'index'])->name('visitors.index');
        Route::get('visitors/{visitor}', [VisitorController::class, 'show'])->name('visitors.show');

        Route::get('conversations', [ConversationController::class, 'index'])->name('conversations.index');
        Route::get('conversations/{conversation}', [ConversationController::class, 'show'])->name('conversations.show');

        Route::get('human-requests', [HumanRequestController::class, 'index'])->name('human-requests.index');
        Route::patch('human-requests/{humanRequest}', [HumanRequestController::class, 'update'])->name('human-requests.update');
    });
});
