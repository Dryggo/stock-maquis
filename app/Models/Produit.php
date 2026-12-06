<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Produit extends Model
{
    protected $fillable = ['nom', 'description', 'prix', 'stock', 'stock_alerte', 'categorie_id'];

    // recuperation d'une categorie de produit
    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class);
    }
}
