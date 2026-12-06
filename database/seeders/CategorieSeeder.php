<?php

namespace Database\Seeders;

use App\Models\Categorie;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = ['Boissons', 'Plats', 'Grillades', 'Divers'];

        foreach ($categories as $nom) {
            Categorie::firstOrCreate(['nom' => $nom]);
        }
    }
}
