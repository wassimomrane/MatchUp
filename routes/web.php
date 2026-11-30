<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Client\ComplexController;
use App\Http\Controllers\Client\BookingController;
use App\Http\Controllers\Client\OpenMatchController;
use App\Http\Controllers\Manager\ManagerDashboardController;
use App\Http\Controllers\Admin\AdminDashboardController;

/*
|--------------------------------------------------------------------------
| Redirections Post-Authentification & Inscription
|--------------------------------------------------------------------------
*/

// Redirection globale /dashboard selon le rôle de l'utilisateur
Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    if ($user->isManager()) {
        return redirect()->route('manager.dashboard');
    }

    return redirect()->route('client.complexes.index');
})->middleware(['auth'])->name('dashboard');

// Alias pour la redirection post-login client
Route::get('/client/dashboard', function () {
    return redirect()->route('client.complexes.index');
})->middleware(['auth', 'role:client'])->name('client.dashboard');


/*
|--------------------------------------------------------------------------
| Routes Publiques (Catalogue & Consultation)
|--------------------------------------------------------------------------
*/

// Accueil / Catalogue
Route::get('/', [ComplexController::class, 'index'])->name('client.complexes.index');
Route::redirect('/home', '/')->name('home');

// Complexes (avec alias de compatibilité)
Route::get('/complexes/{complex}', [ComplexController::class, 'show'])->name('client.complexes.show');
Route::get('/complexes/{complex}', [ComplexController::class, 'show'])->name('complexes.show');

// Fiche terrain & créneaux (supporte fields.show et client.fields.show)
Route::get('/fields/{field}', [ComplexController::class, 'showField'])->name('client.fields.show');
Route::get('/fields/{field}', [ComplexController::class, 'showField'])->name('fields.show');

// Matchs Ouverts (consultation publique)
Route::get('/matches', [OpenMatchController::class, 'index'])->name('client.matches.index');


/*
|--------------------------------------------------------------------------
| Espace Client Authentifié
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:client'])->prefix('client')->name('client.')->group(function () {
    // Réservations
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::delete('/bookings/{booking}', [BookingController::class, 'destroy'])->name('bookings.destroy');

    // Matchs Ouverts (création & participation)
    Route::post('/matches', [OpenMatchController::class, 'store'])->name('matches.store');
    Route::post('/matches/{openMatch}/join', [OpenMatchController::class, 'join'])->name('matches.join');
    Route::post('/matches/{openMatch}/leave', [OpenMatchController::class, 'leave'])->name('matches.leave');
});


/*
|--------------------------------------------------------------------------
| Espace Gérant (Manager)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:manager'])->prefix('manager')->name('manager.')->group(function () {
    Route::get('/dashboard', [ManagerDashboardController::class, 'index'])->name('dashboard');
});


/*
|--------------------------------------------------------------------------
| Espace Administrateur
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
});


/*
|--------------------------------------------------------------------------
| Profil Utilisateur & Déconnexion (Breeze)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';