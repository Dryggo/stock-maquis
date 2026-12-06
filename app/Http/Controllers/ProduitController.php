<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;

class ProduitController extends Controller
{
    // la fonction pour les donnees

    private function tousLesProduits(): array
    {
        return [
            ['id' => 1, 'nom' => 'Chocolat', 'prix' => 10.99, 'stock' => 5, 'description' => 'Un délicieux chocolat'],
            ['id' => 2, 'nom' => 'Bonbon', 'prix' => 19.99, 'stock' => 0, 'description' => 'Un délicieux bonbon'],
            ['id' => 3, 'nom' => 'Ordinateur Lenovo', 'prix' => 500000, 'stock' => 8, 'description' => 'Un ordinateur puissant'],
            ['id' => 4, 'nom' => 'biscuit', 'prix' => 2.99, 'stock' => 10, 'description' => 'Un délicieux biscuit'],
            ['id' => 5, 'nom' => 'Ordinateur Portable HP', 'prix' => 350000, 'stock' => 4, 'description' => 'Core i5, 8Go RAM, 256Go SSD'],
            ['id' => 6, 'nom' => 'Smartphone Samsung', 'prix' => 150000, 'stock' => 15, 'description' => 'Écran AMOLED, 128Go de stockage'],
            ['id' => 7, 'nom' => 'Écouteurs Bluetooth', 'prix' => 15000, 'stock' => 20, 'description' => 'Réduction de bruit active'],
        ];
    }

    // pour recuperer toute la liste
    public function index()
    {
        // $produits = $this->tousLesProduits();
        $produits = Produit::with('categorie')->get();

        return view('produits.index', compact('produits'));
    }

    // pour recuperer un seul

    public function show($id)
    {
        // $produits = $this->tousLesProduits();
        $produit = Produit::findOrFail($id);

        // $produit = collect($produits)->firstWhere('id', (int)$id);


        // if (!$produit) {
        //     abort(404);
        // }

        return view('produits.show', compact('produit'));
    }
}
