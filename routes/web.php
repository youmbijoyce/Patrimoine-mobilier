<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MaterielController;
use App\Http\Controllers\AffectationController;
use App\Http\Controllers\DemandeController;
use App\Http\Controllers\InterventionController;
use App\Http\Controllers\DetenteurController;
use App\Http\Controllers\Auth\LoginController;

// Auth
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Matériels
    Route::get('/materiels', [MaterielController::class, 'index'])->name('materiels.index');
    Route::get('/materiels/create', [MaterielController::class, 'create'])->name('materiels.create');
    Route::post('/materiels', [MaterielController::class, 'store'])->name('materiels.store');
    Route::get('/materiels/inventaire', [MaterielController::class, 'inventaireParService'])->name('materiels.inventaire');
    Route::get('/materiels/{materiel}', [MaterielController::class, 'show'])->name('materiels.show');
    Route::get('/materiels/{materiel}/edit', [MaterielController::class, 'edit'])->name('materiels.edit');
    Route::put('/materiels/{materiel}', [MaterielController::class, 'update'])->name('materiels.update');
    Route::get('/materiels/{materiel}/sortie', [MaterielController::class, 'sortieForm'])->name('materiels.sortie.form');
    Route::post('/materiels/{materiel}/sortie', [MaterielController::class, 'sortieStore'])->name('materiels.sortie.store');

    // Affectations (Dotations)
    Route::get('/affectations', [AffectationController::class, 'index'])->name('affectations.index');
    Route::get('/materiels/{materiel}/affecter', [AffectationController::class, 'create'])->name('affectations.create');
    Route::post('/materiels/{materiel}/affecter', [AffectationController::class, 'store'])->name('affectations.store');

    // Détenteurs
    Route::get('/detenteurs', [DetenteurController::class, 'index'])->name('detenteurs.index');

    // Demandes
    Route::get('/demandes', [DemandeController::class, 'index'])->name('demandes.index');
    Route::get('/demandes/create', [DemandeController::class, 'create'])->name('demandes.create');
    Route::post('/demandes', [DemandeController::class, 'store'])->name('demandes.store');
    Route::get('/demandes/{demande}', [DemandeController::class, 'show'])->name('demandes.show');
    Route::post('/demandes/{demande}/traiter', [DemandeController::class, 'traiter'])->name('demandes.traiter');

    // Interventions
    Route::get('/interventions', [InterventionController::class, 'index'])->name('interventions.index');
    Route::get('/interventions/create', [InterventionController::class, 'create'])->name('interventions.create');
    Route::post('/interventions', [InterventionController::class, 'store'])->name('interventions.store');
    Route::get('/interventions/{intervention}', [InterventionController::class, 'show'])->name('interventions.show');
    Route::put('/interventions/{intervention}/terminer', [InterventionController::class, 'terminer'])->name('interventions.terminer');
});
