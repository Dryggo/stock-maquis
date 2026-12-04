<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProduitController;

Route::get('/', function () {
    return view('accueil');
});

Route::get('/aide', function () {
    return " A l'aide";
});

Route::get('/profil', function () {
    return view('profil', ['nom' => 'Rodrigue', 'metier' => 'Developpeur']);
});

Route::get('/produits', [ProduitController::class, 'index'])->name('produits.index');

Route::get('/produits/{id}', [ProduitController::class, 'show'])->name('produits.show');
