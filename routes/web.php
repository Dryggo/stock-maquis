<?php

use App\Http\Controllers\ProduitController;
use App\Http\Controllers\CategorieController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('accueil');
})->name('accueil');

Route::resource('produits', ProduitController::class);


Route::resource('categories', CategorieController::class)->parameters(['categories' => 'categorie']);
