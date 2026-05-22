<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VisitorController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\BoxController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| ROUTES PUBLIQUES (VISITEURS)
|--------------------------------------------------------------------------
*/

// Page d'accueil avec le catalogue des box
Route::get('/', [VisitorController::class, 'index'])->name('home');

// Détails d'une box spécifique
Route::get('/box/{id}', [BoxController::class, 'show'])->name('box.show');


/*
|--------------------------------------------------------------------------
| ROUTES CLIENTS (AUTHENTIFIÉS)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard Client principal
    Route::get('/dashboard', [ClientController::class, 'index'])->name('dashboard');

    // Gestion de l'abonnement (Pause / Reprise)
    Route::post('/subscription/{id}/pause', [ClientController::class, 'pauseSubscription'])->name('subscription.pause');
    Route::post('/subscription/{id}/resume', [ClientController::class, 'resumeSubscription'])->name('subscription.resume');

    // Laisser un avis sur une box
    Route::get('/review/{box_id}', [BoxController::class, 'createReview'])->name('review.create');

    // Gestion du profil (Généré par Laravel Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Route pour s'abonner à une box
    Route::post('/subscribe/{box_id}', [ClientController::class, 'subscribe'])->name('subscribe');
    // Dans le groupe middleware auth
Route::post('/review/{box_id}', [BoxController::class, 'storeReview'])->name('review.store');
});



/*
|--------------------------------------------------------------------------
| ROUTES ADMINISTRATEUR (SÉCURISÉES)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard Admin (Stats et catalogue)
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Gestion des Box (Ajout / Suppression)
    Route::post('/boxes', [AdminController::class, 'storeBox'])->name('boxes.store');
    Route::delete('/boxes/{id}', [AdminController::class, 'deleteBox'])->name('boxes.delete');
    
    // Gestion des Livraisons (Logistique)
    Route::get('/deliveries', [AdminController::class, 'manageDeliveries'])->name('deliveries');
    Route::post('/deliveries/{id}/update', [AdminController::class, 'updateDeliveryStatus'])->name('deliveries.update');
    
    // Gestion des Abonnés (Liste des clients)
    Route::get('/subscribers', [AdminController::class, 'manageSubscribers'])->name('subscribers');
});

/*
|--------------------------------------------------------------------------
| AUTHENTIFICATION (ROUTES BREEZE)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';