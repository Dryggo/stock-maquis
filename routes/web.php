<?php

use App\Http\Controllers\ProduitController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('accueil');
})->name('accueil');

Route::get('/produits', [ProduitController::class, 'index'])->name('produits.index');

Route::get('/produits/{id}', [ProduitController::class, 'show'])->name('produits.show');
