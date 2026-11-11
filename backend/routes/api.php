<?php

use App\Http\Controllers\Api\V1\AccountController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\AvailabilityController;
use App\Http\Controllers\Api\V1\BookingController;
use App\Http\Controllers\Api\V1\BookingPaymentController;
use App\Http\Controllers\Api\V1\ConfigController;
use App\Http\Controllers\Api\V1\ConnectionTestController;
use App\Http\Controllers\Api\V1\EventController;
use App\Http\Controllers\Api\V1\PackageController;
use App\Http\Controllers\Webhooks\PaymentWebhookController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API v1 — consommée par le site (parcours de réservation) ET l'application mobile
|--------------------------------------------------------------------------
| Site : session + CSRF (Sanctum « stateful »). Mobile : jeton Bearer Sanctum.
| Toute évolution incompatible ⇒ nouvelle version /api/v2, la v1 reste en place.
*/

Route::prefix('v1')->name('api.v1.')->middleware('throttle:api')->group(function () {
    Route::get('config', ConfigController::class)->name('config');
    Route::get('packages', [PackageController::class, 'index'])->name('packages.index');

    Route::get('availability/month', [AvailabilityController::class, 'month'])->name('availability.month');
    Route::get('availability/day', [AvailabilityController::class, 'day'])->name('availability.day');

    Route::post('bookings', [BookingController::class, 'store'])->middleware('throttle:bookings')->name('bookings.store');
    Route::get('bookings/{reference}', [BookingController::class, 'show'])->name('bookings.show');
    Route::post('bookings/{reference}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::get('bookings/{reference}/calendar.ics', [BookingController::class, 'calendar'])->name('bookings.calendar');
    Route::post('bookings/{reference}/payments/manual', [BookingPaymentController::class, 'manual'])->middleware('throttle:bookings')->name('bookings.payments.manual');
    Route::post('bookings/{reference}/payments/checkout', [BookingPaymentController::class, 'checkout'])->middleware('throttle:bookings')->name('bookings.payments.checkout');
    Route::post('bookings/{reference}/connection-test', [ConnectionTestController::class, 'store'])->name('bookings.connection-test');
    Route::post('connection-test/upload', [ConnectionTestController::class, 'upload'])->middleware('throttle:speedtest')->name('connection-test.upload');

    Route::post('auth/code', [AuthController::class, 'requestCode'])->middleware('throttle:otp')->name('auth.code');
    Route::post('auth/verify', [AuthController::class, 'verify'])->middleware('throttle:otp')->name('auth.verify');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('auth/logout', [AuthController::class, 'logout'])->name('auth.logout');
        Route::get('me', [AuthController::class, 'me'])->name('me');
        Route::get('me/bookings', [AccountController::class, 'bookings'])->name('me.bookings');
        Route::get('me/credits', [AccountController::class, 'credits'])->name('me.credits');
    });

    Route::post('events', [EventController::class, 'store'])->middleware('throttle:events')->name('events.store');
});

// Notifications des agrégateurs de paiement (signature vérifiée dans le driver).
Route::post('webhooks/payments/{provider}', PaymentWebhookController::class)
    ->middleware('throttle:webhooks')
    ->name('webhooks.payments');
