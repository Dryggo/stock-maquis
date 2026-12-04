<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProduitController extends Controller
{
    public function index()
    {
        $produits = [
            ['id' => 1, 'nom' => 'Chocolat', 'prix' => 10.99, 'stock' => 5],
            ['id' => 2, 'nom' => 'Bonbon', 'prix' => 19.99, 'stock' => 0],
            ['id' => 3, 'nom' => 'Ordinateur', 'prix' => 5.49, 'stock' => 8],
            ['id' => 4, 'nom' => 'biscuit', 'prix' => 2.99, 'stock' => 10]
        ];
        return view('produits.index', compact('produits'));
    }

    public function show($id)
    {
        $produits = [
            ['id' => 1, 'nom' => 'Chocolat', 'prix' => 10.99, 'stock' => 5, 'description' => 'Un délicieux chocolat'],
            ['id' => 2, 'nom' => 'Bonbon', 'prix' => 19.99, 'stock' => 0, 'description' => 'Un délicieux bonbon'],
            ['id' => 3, 'nom' => 'Ordinateur Lenovo', 'prix' => 500000, 'stock' => 8, 'description' => 'Un ordinateur puissant'],
            ['id' => 4, 'nom' => 'biscuit', 'prix' => 2.99, 'stock' => 10, 'description' => 'Un délicieux biscuit'],
            ['id' => 5, 'nom' => 'Ordinateur Portable HP', 'prix' => 350000, 'stock' => 4, 'description' => 'Core i5, 8Go RAM, 256Go SSD'],
            ['id' => 6, 'nom' => 'Smartphone Samsung', 'prix' => 150000, 'stock' => 15, 'description' => 'Écran AMOLED, 128Go de stockage'],
            ['id' => 7, 'nom' => 'Écouteurs Bluetooth', 'prix' => 15000, 'stock' => 20, 'description' => 'Réduction de bruit active'],
        ];
        $produit = collect($produits)->firstWhere('id', $id);
        if (!$produit) {
            abort(404);
        }
        return view('produits.show', compact('produit', 'id'));
    }
}
