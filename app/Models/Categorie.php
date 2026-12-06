<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Produit;

class Categorie extends Model
{
    protected $fillable = ['nom'];

    // recuperation de tous les produits d'une categorie
    public function produits(): HasMany
    {
        return $this->hasMany(Produit::class);
    }
}
