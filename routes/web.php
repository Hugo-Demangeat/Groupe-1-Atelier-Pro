<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\SalleController;
use App\Http\Controllers\admin\MaterielController;
use App\Http\Controllers\admin\EvenementController;
use App\Http\Controllers\admin\TypeMaterielController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\loginRegister\AuthController;
use App\Http\Controllers\application\ReservationController;
use App\Http\Controllers\application\ProfilController;
use App\Http\Controllers\application\AccueilController;

/*
Public Routes
*/

// Page d'accueil
Route::get('/', [AccueilController::class, 'index'])->name('accueil');

/*
Authentification Routes
*/

Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'afficherLogin')->name('login');
    Route::post('/login', 'login');
    Route::get('/register', 'afficherRegister')->name('register');
    Route::post('/register', 'register');
    Route::post('/logout', 'logout')->name('logout');
});

/*
User Routes
*/

Route::middleware('auth')->group(function () {
    // Calendrier et événements
    Route::get('/calendrier', [EvenementController::class, 'calendrier'])->name('calendrier');
    Route::get('/evenements/{evenement}', [EvenementController::class, 'show'])->name('app.evenement');
    
    // Réservations
    Route::post('/evenements/{evenement}/reservations', [ReservationController::class, 'store'])->name('reservations.store');
    Route::delete('/evenements/{evenement}/reservations/{user}', [ReservationController::class, 'destroy'])->name('reservations.destroy');
    
    // Profil utilisateur
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.updatePassword');
});

/*
Professeur Routes
*/

Route::middleware(\App\Http\Middleware\ProfesseurMiddleware::class)->group(function () {
    Route::get('/evenements/professeur/create', [EvenementController::class, 'createForUser'])->name('app.evenements.create');
    Route::post('/evenements/professeur', [EvenementController::class, 'storeForUser'])->name('app.evenements.store');
    Route::get('/evenements/{evenement}/edit', [EvenementController::class, 'editForUser'])->name('app.evenements.edit');
    Route::put('/evenements/{evenement}', [EvenementController::class, 'updateForUser'])->name('app.evenements.update');
});

/*
Admin Routes
*/

Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
    
    // Gestion des ressources
    Route::resource('salles', SalleController::class);
    Route::resource('materiels', MaterielController::class);
    Route::resource('evenements', EvenementController::class);
    Route::resource('typemateriels', TypeMaterielController::class);
    
    // Activation des utilisateurs
    Route::get('users/pending', [UserController::class, 'pending'])->name('admin.users.pending');
    Route::post('users/{user}/activate', [UserController::class, 'activate'])->name('admin.users.activate');

    // Gestion des utilisateurs
    Route::get('users', [UserController::class, 'index'])->name('admin.users.index');
    Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
    Route::put('users/{user}', [UserController::class, 'update'])->name('admin.users.update');
    Route::delete('users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');
});

/*
API Routes
*/

    // API pour récupérer les matériels d'une salle
Route::prefix('api')->middleware('auth')->group(function () {
    Route::get('/salles/{salle}/materiels', [EvenementController::class, 'getMaterielsBySalle'])->name('api.salles.materiels');
});