<?php

use App\Http\Controllers\Api\V1\ActivityController;
use App\Http\Controllers\Api\V1\Admin;
use App\Http\Controllers\Api\V1\BookingController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\ContactController;
use App\Http\Controllers\Api\V1\NewsletterController;
use App\Http\Controllers\Api\V1\SettingsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Lotus Holidays : /api/v1
|--------------------------------------------------------------------------
| Langue des réponses : ?lang=fr|en (ou en-tête Accept-Language / X-Locale).
*/

Route::prefix('v1')->group(function () {
    Route::get('health', fn () => response()->json(['status' => 'ok', 'time' => now()->toIso8601String()]));

    // ----- Catalogue public -----
    Route::get('categories', [CategoryController::class, 'index']);
    Route::get('activities', [ActivityController::class, 'index']);
    Route::get('activities/{slug}', [ActivityController::class, 'show']);
    Route::get('activities/{slug}/related', [ActivityController::class, 'related']);
    Route::get('settings/contact', [SettingsController::class, 'contact']);

    // ----- Formulaires publics -----
    Route::post('bookings', [BookingController::class, 'store'])->middleware('throttle:bookings');
    Route::post('bookings/lookup', [BookingController::class, 'lookup'])->middleware('throttle:lookup');
    Route::post('contact', [ContactController::class, 'store'])->middleware('throttle:contact');
    Route::post('newsletter', [NewsletterController::class, 'subscribe'])->middleware('throttle:newsletter');

    // ----- Back-office -----
    Route::prefix('admin')->group(function () {
        Route::post('login', [Admin\AuthController::class, 'login'])->middleware('throttle:login');

        Route::middleware(['auth:sanctum', 'admin'])->group(function () {
            Route::post('logout', [Admin\AuthController::class, 'logout']);
            Route::get('me', [Admin\AuthController::class, 'me']);
            Route::get('dashboard', Admin\DashboardController::class);

            Route::apiResource('activities', Admin\ActivityController::class);
            Route::apiResource('categories', Admin\CategoryController::class);

            Route::get('bookings', [Admin\BookingController::class, 'index']);
            Route::get('bookings/{booking}', [Admin\BookingController::class, 'show']);
            Route::patch('bookings/{booking}/status', [Admin\BookingController::class, 'updateStatus']);
            Route::delete('bookings/{booking}', [Admin\BookingController::class, 'destroy']);

            Route::get('contact-messages', [Admin\ContactMessageController::class, 'index']);
            Route::get('contact-messages/{contactMessage}', [Admin\ContactMessageController::class, 'show']);
            Route::patch('contact-messages/{contactMessage}', [Admin\ContactMessageController::class, 'update']);
            Route::delete('contact-messages/{contactMessage}', [Admin\ContactMessageController::class, 'destroy']);

            Route::get('newsletter-subscribers', [Admin\SubscriberController::class, 'index']);
            Route::get('newsletter-subscribers/export', [Admin\SubscriberController::class, 'export']);
            Route::delete('newsletter-subscribers/{subscriber}', [Admin\SubscriberController::class, 'destroy']);

            Route::post('media', [Admin\MediaController::class, 'store']);
        });
    });
});
