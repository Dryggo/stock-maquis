<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Produit;
use App\Models\Categorie;
use Illuminate\Database\Seeder;

class ProduitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //recuperation des categorie
        $boissons = Categorie::where('nom', 'Boissons')->firstOrFail();
        $plats = Categorie::where('nom', 'Plats')->firstOrFail();
        $grillades = Categorie::where('nom', 'Grillades')->firstOrFail();

        // creation des produits
        Produit::create(['nom' => 'Coca-cola', 'prix' => 1000, 'categorie_id' => $boissons->id]);
        Produit::create(['nom' => 'Eau minérale', 'prix' => 500, 'categorie_id' => $boissons->id]);
        Produit::create(['nom' => 'Riz au poulet', 'prix' => 2500, 'categorie_id' => $plats->id]);
        Produit::create(['nom' => 'Atiéké poisson', 'prix' => 2000, 'categorie_id' => $plats->id]);
        Produit::create(['nom' => 'Poulet braisé', 'prix' => 3500, 'categorie_id' => $grillades->id]);
        Produit::create(['nom' => 'Poisson braisé', 'prix' => 3000, 'categorie_id' => $grillades->id]);
    }
}
