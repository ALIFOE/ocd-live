<?php

use App\Http\Controllers\Web\AccountController;
use App\Http\Controllers\Web\BookingController;
use App\Http\Controllers\Web\ContactController;
use App\Http\Controllers\Web\LoginController;
use App\Http\Controllers\Web\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');

// Qui sommes-nous ? & vie de l'église
Route::get('/notre-eglise', [PageController::class, 'concept'])->name('concept');
Route::get('/nos-eglises', [PageController::class, 'churches'])->name('churches');
Route::get('/ministeres', [PageController::class, 'ministeres'])->name('ministeres');
Route::get('/ministeres/{slug}', [PageController::class, 'ministere'])->name('ministere.show');
Route::get('/groupes-de-maison', [PageController::class, 'groupes'])->name('groupes');
Route::get('/formations', [PageController::class, 'formations'])->name('formations');
Route::get('/temoignages', [PageController::class, 'temoignages'])->name('temoignages');
Route::get('/servir', [PageController::class, 'servir'])->name('servir');
Route::get('/signalement', [PageController::class, 'signalement'])->name('signalement');

// Actualités (gérées dans l'administration → Contenus → Actualités)
Route::get('/actualites', [PageController::class, 'actualites'])->name('actualites.index');
Route::get('/actualites/{actualite}', [PageController::class, 'actualite'])->name('actualites.show');

// Médias, événements, dons, pages pratiques
Route::get('/evenements', [PageController::class, 'pricing'])->name('pricing');
Route::get('/predications', [PageController::class, 'sermons'])->name('sermons');
Route::get('/medias', [PageController::class, 'medias'])->name('medias');
Route::get('/dons', [PageController::class, 'giving'])->name('giving');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/conditions-generales', [PageController::class, 'terms'])->name('terms');
Route::get('/confidentialite', [PageController::class, 'privacy'])->name('privacy');
Route::get('/test-connexion', [PageController::class, 'connectionTest'])->name('connection-test');

Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:contact')->name('contact.store');

// Parcours d'inscription aux événements (la page appelle l'API v1).
Route::get('/inscription', [BookingController::class, 'wizard'])->name('booking.wizard');
Route::get('/inscription/{reference}', [BookingController::class, 'show'])->name('bookings.show');
Route::post('/inscription/{reference}/paiement', [BookingController::class, 'pay'])->middleware('throttle:bookings')->name('bookings.pay');
Route::post('/inscription/{reference}/paiement-en-ligne', [BookingController::class, 'checkout'])->middleware('throttle:bookings')->name('bookings.checkout');
Route::get('/inscription/{reference}/retour-paiement', [BookingController::class, 'paymentReturn'])->name('bookings.payment-return');
Route::post('/inscription/{reference}/annuler', [BookingController::class, 'cancel'])->middleware('throttle:bookings')->name('bookings.cancel');

// Espace membre : connexion par code e-mail, sans mot de passe.
Route::middleware('guest')->group(function () {
    Route::get('/connexion', [LoginController::class, 'show'])->name('login');
    Route::post('/connexion/code', [LoginController::class, 'sendCode'])->middleware('throttle:otp')->name('login.code');
    Route::post('/connexion/verifier', [LoginController::class, 'verify'])->middleware('throttle:otp')->name('login.verify');
});
Route::post('/deconnexion', [LoginController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/mon-espace', [AccountController::class, 'index'])->middleware('auth')->name('account');
