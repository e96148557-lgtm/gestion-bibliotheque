<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SalleController;
use App\Http\Controllers\EtagereController;
use App\Http\Controllers\TiroirController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\SubscriberController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\BookloanController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\LibraryRegisterController;
use Illuminate\Support\Facades\Route;

// Route d'accueil

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Routes protégées par authentification
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Tableau de bord
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Gestion des bibliothèques (Gestionnaire Principal uniquement)
    Route::middleware(['role:gestionnaire_principal'])->group(function () {
        Route::resource('libraries', LibraryController::class);
    });
    
    // Gestion des livres (Gestionnaire Principal et Chargé Enregistrement)
    Route::middleware(['role:gestionnaire_principal,charge_enregistrement'])->group(function () {
        Route::resource('books', BookController::class);
        Route::get('books/{book}/pdf', [BookController::class, 'downloadPdf'])->name('books.pdf');
        Route::resource('categories', CategoryController::class);
        Route::resource('stocks', StockController::class);
        Route::get('stocks/pdf', [StockController::class, 'exportPdf'])->name('stocks.pdf');
        Route::resource('salles', SalleController::class);
        Route::resource('etageres', EtagereController::class);
        Route::resource('tiroirs', TiroirController::class);
    });
    
    // Gestion des abonnés et emprunts (Gestionnaire Principal et Chargé Emprunts)
    Route::middleware(['role:gestionnaire_principal,charge_emprunts'])->group(function () {
    Route::resource('subscribers', SubscriberController::class);
    Route::resource('loans', LoanController::class);
    Route::get('loans/{loan}/pdf', [LoanController::class, 'downloadPdf'])->name('loans.pdf');
    Route::get('loans/export/pdf', [LoanController::class, 'exportListPdf'])->name('loans.export.pdf');
    Route::resource('bookloans', BookloanController::class);
    Route::post('/bookloans/{bookloan}/return', [BookloanController::class, 'returnBook'])->name('bookloans.return');
    });
    
    // Gestion des agents (Gestionnaire Principal uniquement)
    Route::middleware(['role:gestionnaire_principal'])->group(function () {
        Route::resource('agents', AgentController::class);
    });

 
    
    // Afficher le formulaire d'inscription
    Route::get('/libraries/register', [LibraryRegisterController::class, 'create'])
        ->name('libraries.register');

    // Traiter le formulaire d'inscription
    
    // Profil utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
