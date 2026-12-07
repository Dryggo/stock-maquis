<?php

use App\Http\Controllers\ProduitController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ConnexionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('accueil');
})->name('accueil');

// Route::resource('produits', ProduitController::class);

// Route::resource('categories', CategorieController::class)->parameters(['categories' => 'categorie']);



// les routes de connexion
Route::get('/connexion', [ConnexionController::class, 'afficher'])->name('login');
Route::post('/connexion', [ConnexionController::class, 'connecter']);
// les routes de deconnexion
Route::post('/deconnexion', [ConnexionController::class, 'deconnecter'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::resource('produits', ProduitController::class)->except(['destroy']);

    Route::delete('/produits/{produit}', [
        ProduitController::class,
        'destroy'
    ])->name('produits.destroy')->middleware('role:admin,gerant');
});
Route::middleware(['role:admin'])->group(function () {

    Route::resource('categories', CategorieController::class)->parameters(['categories' => 'categorie']);
});
