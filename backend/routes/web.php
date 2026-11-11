<?php

use App\Http\Controllers\Web\AccountController;
use App\Http\Controllers\Web\BookingController;
use App\Http\Controllers\Web\ContactController;
use App\Http\Controllers\Web\LoginController;
use App\Http\Controllers\Web\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/le-concept', [PageController::class, 'concept'])->name('concept');
Route::get('/tarifs', [PageController::class, 'pricing'])->name('pricing');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/conditions-generales', [PageController::class, 'terms'])->name('terms');
Route::get('/confidentialite', [PageController::class, 'privacy'])->name('privacy');
Route::get('/test-connexion', [PageController::class, 'connectionTest'])->name('connection-test');

Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:contact')->name('contact.store');

// Parcours de réservation (la page appelle l'API v1, comme l'application mobile).
Route::get('/reserver', [BookingController::class, 'wizard'])->name('booking.wizard');
Route::get('/reservation/{reference}', [BookingController::class, 'show'])->name('bookings.show');
Route::post('/reservation/{reference}/paiement', [BookingController::class, 'pay'])->middleware('throttle:bookings')->name('bookings.pay');
Route::post('/reservation/{reference}/paiement-en-ligne', [BookingController::class, 'checkout'])->middleware('throttle:bookings')->name('bookings.checkout');
Route::get('/reservation/{reference}/retour-paiement', [BookingController::class, 'paymentReturn'])->name('bookings.payment-return');
Route::post('/reservation/{reference}/annuler', [BookingController::class, 'cancel'])->name('bookings.cancel');

// Espace vendeur : connexion par code e-mail, sans mot de passe.
Route::middleware('guest')->group(function () {
    Route::get('/connexion', [LoginController::class, 'show'])->name('login');
    Route::post('/connexion/code', [LoginController::class, 'sendCode'])->middleware('throttle:otp')->name('login.code');
    Route::post('/connexion/verifier', [LoginController::class, 'verify'])->middleware('throttle:otp')->name('login.verify');
});
Route::post('/deconnexion', [LoginController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/mon-espace', [AccountController::class, 'index'])->middleware('auth')->name('account');
