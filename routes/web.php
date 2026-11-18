<?php

use App\Http\Controllers\AvisController;
use App\Http\Controllers\DecisionController;
use App\Http\Controllers\DossierController;
use App\Http\Controllers\EtapeController;
use App\Http\Controllers\EvenementController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupervisionController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\EnsureUserIsActive;
use App\Models\Evenement;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/evenements');

// "auth" : connecté. EnsureUserIsActive : un compte bloqué est déconnecté.
Route::middleware(['auth', EnsureUserIsActive::class])->group(function () {
    // Breeze redirige vers "dashboard" après la connexion
    Route::redirect('/dashboard', '/evenements')->name('dashboard');

    // --- Socle : mes demandes (tous les rôles) ---
    // Ces routes doivent être AVANT la resource (sinon "archives" serait pris pour un identifiant)
    Route::get('evenements/archives', [EvenementController::class, 'archives'])->name('evenements.archives');
    Route::patch('evenements/{evenement}/archive', [EvenementController::class, 'archive'])->name('evenements.archive');
    Route::patch('evenements/{evenement}/restore', [EvenementController::class, 'restore'])
        ->withTrashed()
        ->name('evenements.restore');

    Route::resource('evenements', EvenementController::class)->except(['destroy']);
    Route::resource('evenements.etapes', EtapeController::class)->shallow()->except(['index', 'show']);

    // --- Agent ---
    Route::get('dossiers', [DossierController::class, 'index'])
        ->name('dossiers.index')
        ->can('viewAny', Evenement::class);
    Route::patch('etapes/{etape}/avis', AvisController::class)
        ->name('etapes.avis')
        ->can('review', 'etape');

    // --- Admin ---
    Route::get('supervision', [SupervisionController::class, 'index'])
        ->name('supervision.index')
        ->can('viewAll', Evenement::class);
    Route::patch('evenements/{evenement}/decision', DecisionController::class)
        ->name('evenements.decision')
        ->can('decide', 'evenement');

    Route::get('utilisateurs', [UserController::class, 'index'])
        ->name('users.index')
        ->can('viewAny', User::class);
    Route::get('utilisateurs/creer', [UserController::class, 'create'])
        ->name('users.create')
        ->can('create', User::class);
    Route::post('utilisateurs', [UserController::class, 'store'])
        ->name('users.store')
        ->can('create', User::class);
    Route::get('utilisateurs/{user}/gerer', [UserController::class, 'edit'])
        ->name('users.edit')
        ->can('update', 'user');
    Route::put('utilisateurs/{user}', [UserController::class, 'update'])
        ->name('users.update')
        ->can('update', 'user');
    Route::patch('utilisateurs/{user}/role', [UserController::class, 'updateRole'])
        ->name('users.role')
        ->can('update', 'user');
    Route::patch('utilisateurs/{user}/mot-de-passe', [UserController::class, 'updatePassword'])
        ->name('users.password')
        ->can('update', 'user');
    Route::patch('utilisateurs/{user}/blocage', [UserController::class, 'toggleBlock'])
        ->name('users.block')
        ->can('update', 'user');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';