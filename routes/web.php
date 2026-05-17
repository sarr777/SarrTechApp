<?php

use App\Http\Controllers\AproposController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\InfoUserController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceReaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;  

Route::get('/', [InfoUserController::class, 'index'])->name('vitrine');
Route::post('/newsletters', [NewsletterController::class, 'store'])->name('newsletters.store');
Route::post('/contacts', [ContactController::class, 'store'])->name('contacts.store');




Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Routes pour Auth
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Routes pour l'administration
Route::prefix('admin')->middleware(['auth', 'verified'])->group(function () {

    // Routes pour les serviceReas
    Route::get('/serviceReas', [ServiceReaController::class, 'index'])->name('serviceReas.liste');
    Route::post('/serviceReas', [ServiceReaController::class, 'store'])->name('serviceReas.store');
    Route::get('/serviceReas/{serviceRea}', [ServiceReaController::class, 'show'])->name('serviceReas.show');
    Route::put('/serviceReas/{serviceRea}', [ServiceReaController::class, 'update'])->name('serviceReas.update');
    Route::delete('/serviceReas/{serviceRea}', [ServiceReaController::class, 'destroy'])->name('serviceReas.destroy');
    Route::patch('/serviceReas/{serviceRea}/activate', [ServiceReaController::class, 'activate'])->name('serviceReas.activate');

    // Routes pour les apropos
    Route::get('/apropos', [AproposController::class, 'index'])->name('apropos.liste');
    Route::post('/apropos', [AproposController::class, 'store'])->name('apropos.store');
    Route::get('/apropos/{apropos}', [AproposController::class, 'show'])->name('apropos.show');
    Route::put('/apropos/{apropos}', [AproposController::class, 'update'])->name('apropos.update');
    Route::delete('/apropos/{apropos}', [AproposController::class, 'destroy'])->name('apropos.destroy');
    Route::patch('/apropos/{apropos}/activate', [AproposController::class, 'activate'])->name('apropos.activate');

    // Routes pour les contacts
    Route::get('/contacts', [ContactController::class, 'index'])->name('contacts.liste');
    Route::get('/contacts/{contact}', [ContactController::class, 'show'])->name('contacts.show');
    Route::put('/contacts/{contact}', [ContactController::class, 'update'])->name('contacts.update');
    Route::delete('/contacts/{contact}', [ContactController::class, 'destroy'])->name('contacts.destroy');

    // Routes pour les newsletters
    Route::get('/newsletters', [NewsletterController::class, 'index'])->name('newsletters.liste');
    Route::post('/newsletter/send', [NewsletterController::class, 'sendNewsletter'])->name('newsletter.send');
    Route::get('/newsletters/{newsletter}', [NewsletterController::class, 'show'])->name('newsletters.show');
    Route::put('/newsletters/{newsletter}', [NewsletterController::class, 'update'])->name('newsletters.update');
    Route::delete('/newsletters/{newsletter}', [NewsletterController::class, 'destroy'])->name('newsletters.destroy');

    // Routes pour les utilisateurs
    Route::get('/users', [UserController::class, 'index'])->name('users.liste');
    Route::post('/change-password', [UserController::class, 'changePassword'])->name('password.change');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::patch('/users/{user}/activate', [UserController::class, 'activate'])->name('users.activate');

});

require __DIR__.'/auth.php';
