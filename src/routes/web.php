<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\AppuntamentoController;
use App\Http\Controllers\FinanzeController;
use Illuminate\Support\Facades\Route;

// Root → login
Route::get('/', fn() => redirect()->route('login'));

// Autenticazione
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Area protetta
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Clienti
    Route::resource('clienti', ClienteController::class);

    // Appuntamenti
    Route::resource('appuntamenti', AppuntamentoController::class);

    // Finanze - Incassi
    Route::get('/finanze/incassi', [FinanzeController::class, 'incassi'])->name('finanze.incassi');
    Route::post('/finanze/incassi', [FinanzeController::class, 'storeIncasso'])->name('finanze.incassi.store');
    Route::delete('/finanze/incassi/{incasso}', [FinanzeController::class, 'destroyIncasso'])->name('finanze.incassi.destroy');

    // Finanze - Uscite
    Route::get('/finanze/uscite', [FinanzeController::class, 'uscite'])->name('finanze.uscite');
    Route::post('/finanze/uscite', [FinanzeController::class, 'storeUscita'])->name('finanze.uscite.store');
    Route::delete('/finanze/uscite/{uscita}', [FinanzeController::class, 'destroyUscita'])->name('finanze.uscite.destroy');

    // Finanze - Utili
    Route::get('/finanze/utili', [FinanzeController::class, 'utili'])->name('finanze.utili');
});
