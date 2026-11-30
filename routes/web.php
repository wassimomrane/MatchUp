<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\ComplexController as AdminComplexController;
use App\Http\Controllers\Client\BookingController;
use App\Http\Controllers\Client\ComplexController;
use App\Http\Controllers\Client\OpenMatchController;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\Manager\ComplexController as ManagerComplexController;
use App\Http\Controllers\Manager\FieldController as ManagerFieldController;
use App\Http\Controllers\Manager\ManagerDashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Redirections post-authentification
|--------------------------------------------------------------------------
*/

// Redirection globale /dashboard selon le rôle de l'utilisateur
Route::get('/dashboard', DashboardRedirectController::class)
    ->middleware('auth')
    ->name('dashboard');

// Alias historique pour la redirection post-login client
Route::get('/client/dashboard', DashboardRedirectController::class)
    ->middleware(['auth', 'role:client'])
    ->name('client.dashboard');


/*
|--------------------------------------------------------------------------
| Routes publiques (catalogue & consultation)
|--------------------------------------------------------------------------
*/

Route::get('/', [ComplexController::class, 'index'])->name('client.complexes.index');
Route::redirect('/home', '/')->name('home');

Route::get('/complexes/{complex}', [ComplexController::class, 'show'])
    ->whereNumber('complex')
    ->name('complexes.show');

Route::get('/fields/{field}', [ComplexController::class, 'showField'])
    ->whereNumber('field')
    ->name('fields.show');

Route::get('/matches', [OpenMatchController::class, 'index'])->name('client.matches.index');


/*
|--------------------------------------------------------------------------
| Espace client authentifié
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:client'])->prefix('client')->name('client.')->group(function () {
    Route::resource('bookings', BookingController::class)
        ->only(['index', 'store', 'destroy'])
        ->where(['booking' => '[0-9]+']);

    Route::post('/matches', [OpenMatchController::class, 'store'])->name('matches.store');
    Route::post('/matches/{openMatch}/join', [OpenMatchController::class, 'join'])
        ->whereNumber('openMatch')
        ->name('matches.join');
    Route::post('/matches/{openMatch}/leave', [OpenMatchController::class, 'leave'])
        ->whereNumber('openMatch')
        ->name('matches.leave');
});


/*
|--------------------------------------------------------------------------
| Espace gérant
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:manager'])->prefix('manager')->name('manager.')->group(function () {
    Route::get('/dashboard', [ManagerDashboardController::class, 'index'])->name('dashboard');

    Route::resource('complexes', ManagerComplexController::class)
        ->where(['complex' => '[0-9]+']);

    // index/create/store : /complexes/{complex}/fields ; show/edit/update/destroy : /fields/{field}
    Route::resource('complexes.fields', ManagerFieldController::class)
        ->shallow()
        ->where(['complex' => '[0-9]+', 'field' => '[0-9]+']);
});


/*
|--------------------------------------------------------------------------
| Espace administrateur
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('complexes', AdminComplexController::class)
        ->only(['index', 'show', 'destroy'])
        ->where(['complex' => '[0-9]+']);

    Route::patch('/complexes/{complex}/approve', [AdminComplexController::class, 'approve'])
        ->whereNumber('complex')
        ->name('complexes.approve');
    Route::patch('/complexes/{complex}/revoke', [AdminComplexController::class, 'revoke'])
        ->whereNumber('complex')
        ->name('complexes.revoke');
});


/*
|--------------------------------------------------------------------------
| Profil utilisateur (Breeze)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
