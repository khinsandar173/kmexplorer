<?php

use App\Http\Controllers\Admin\AiSettingController as AdminAiSettingController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CityController as AdminCityController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\PlaceComparisonController as AdminPlaceComparisonController;
use App\Http\Controllers\Admin\PlaceController as AdminPlaceController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\TourController as AdminTourController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PlaceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicComparisonController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TourController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('welcome');

Route::get('/language/{locale}', function (string $locale): RedirectResponse {
    abort_unless(in_array($locale, ['en', 'my', 'ko'], true), 404);

    session()->put('locale', $locale);

    return redirect()->back();
})->name('language.switch');

Route::get('/places', [PlaceController::class, 'index'])->name('places.index');
Route::get('/places/{place:slug}', [PlaceController::class, 'show'])->name('places.show');
Route::get('/tours', [TourController::class, 'index'])->name('tours.index');
Route::get('/tours/{tour:slug}', [TourController::class, 'show'])->name('tours.show');
Route::get('/compare', [PublicComparisonController::class, 'index'])->name('compare.index');
Route::post('/compare/add/{place:slug}', [PublicComparisonController::class, 'addToCompare'])->name('compare.add');
Route::get('/compare/pair/{place:slug}/{other:slug}', [PublicComparisonController::class, 'pair'])
    ->name('compare.pair')
    ->withoutScopedBindings();
Route::get('/compare/{comparison}', [PublicComparisonController::class, 'show'])->name('compare.show');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');
Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:contact')->name('contact.store');
Route::post('/chatbot/message', [ChatbotController::class, 'handleChat'])->middleware('throttle:20,1')->name('chatbot.message');
Route::delete('/chatbot/history', [ChatbotController::class, 'clearHistory'])->middleware('auth')->name('chatbot.clear');

require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
    Route::get('/user/dashboard', [DashboardController::class, 'user'])->name('user.dashboard');
    Route::get('/user/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::patch('/user/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::post('/tours/{tour:slug}/bookings', [BookingController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('bookings.store');

    Route::post('/places/{place:slug}/reviews', [ReviewController::class, 'storeForPlace'])
        ->middleware('throttle:10,1')
        ->name('reviews.places.store');
    Route::post('/tours/{tour:slug}/reviews', [ReviewController::class, 'storeForTour'])
        ->middleware('throttle:10,1')
        ->name('reviews.tours.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])
        ->name('reviews.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'admin'])->name('dashboard');
    Route::get('users', [DashboardController::class, 'users'])->name('users');
    Route::resource('places', AdminPlaceController::class)->except(['show']);
    Route::resource('cities', AdminCityController::class)->except(['show']);
    Route::resource('categories', AdminCategoryController::class)->except(['show']);
    Route::resource('comparisons', AdminPlaceComparisonController::class)->except(['show']);
    Route::resource('tours', AdminTourController::class)->except(['show']);
    Route::get('bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::patch('bookings/{booking}', [AdminBookingController::class, 'update'])->name('bookings.update');
    Route::get('reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::delete('reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::get('contact-messages', [AdminContactMessageController::class, 'index'])->name('contact-messages.index');
    Route::get('contact-messages/{contactMessage}', [AdminContactMessageController::class, 'show'])->name('contact-messages.show');
    Route::patch('contact-messages/{contactMessage}/read', [AdminContactMessageController::class, 'markAsRead'])->name('contact-messages.read');
    Route::delete('contact-messages/{contactMessage}', [AdminContactMessageController::class, 'destroy'])->name('contact-messages.destroy');
    Route::get('ai-settings', [AdminAiSettingController::class, 'index'])->name('ai-settings.index');
    Route::put('ai-settings', [AdminAiSettingController::class, 'update'])->name('ai-settings.update');
    Route::post('ai-settings/knowledge', [AdminAiSettingController::class, 'storeKnowledge'])->name('ai-settings.knowledge.store');
    Route::delete('ai-settings/knowledge/{knowledgeBase}', [AdminAiSettingController::class, 'destroyKnowledge'])->name('ai-settings.knowledge.destroy');
});

