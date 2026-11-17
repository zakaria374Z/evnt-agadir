<?php

use App\Http\Controllers\AvisController;
use App\Http\Controllers\DecisionController;
use App\Http\Controllers\DossierController;
use App\Http\Controllers\EtapeController;
use App\Http\Controllers\EvenementController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupervisionController;
use App\Http\Controllers\UserController;
use App\Models\Evenement;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/evenements');

Route::middleware('auth')->group(function () {
    Route::redirect('/dashboard', '/evenements')->name('dashboard');

    Route::get('evenements/archives', [EvenementController::class, 'archives'])->name('evenements.archives');
    Route::patch('evenements/{evenement}/archive', [EvenementController::class, 'archive'])->name('evenements.archive');
    Route::patch('evenements/{evenement}/restore', [EvenementController::class, 'restore'])
        ->withTrashed()
        ->name('evenements.restore');

    Route::resource('evenements', EvenementController::class)->except(['destroy']);
    Route::resource('evenements.etapes', EtapeController::class)->shallow()->except(['index', 'show']);

    Route::get('dossiers', [DossierController::class, 'index'])
        ->name('dossiers.index')
        ->can('viewAny', Evenement::class);
    Route::patch('etapes/{etape}/avis', AvisController::class)
        ->name('etapes.avis')
        ->can('review', 'etape');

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
    Route::patch('utilisateurs/{user}/role', [UserController::class, 'updateRole'])
        ->name('users.role')
        ->can('update', 'user');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';