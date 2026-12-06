<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;
use App\Models\Produit;

class ProduitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //recuperation de tous les produits
        $produits = Produit::with('categorie')->orderBy('nom')->get();
        return view('produits.index', compact('produits'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //recuperer toutes les categories presentes
        $categories = Categorie::orderBy('nom')->get();
        return view('produits.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validate = $request->validate([
            'nom' => 'required|string|max:150',
            'prix' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'stock' => 'required|integer|min:0',
            'stock_alerte' => 'required|integer|min:0',
            'categorie_id' => 'required|exists:categories,id',
        ], [
            'nom.required' => 'Le nom est obligatoire',
            'nom.max' => 'Le nom ne doit pas dépasser 100 caractères.',
            'prix.required' => 'Le prix est obligatoire',
            'prix.min' => 'Le prix ne peut pas être négatif.',
            'stock.required' => 'Le stock est obligatoire',
            'stock.min' => 'Le stock ne peut pas être négatif.',
            'stock_alerte.required' => 'Le stock alerte est obligatoire',
            'stock_alerte.min' => 'Le stock alerte ne peut pas être négatif.',
            'categorie_id.exists' => 'Cette catégorie n’existe pas.',

        ]);
        //pour l'insertion des donnees
        Produit::create($validate);
        return redirect()->route('produits.index')->with('succes', 'Produit ajouté');
    }

    /**
     * Display the specified resource.
     */
    public function show(Produit $produit)
    {
        //Recuperation d'un seul produit
        return view('produits.show', compact('produit'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produit $produit)
    {
        //recuperation des categories
        $categories = Categorie::orderBy('nom')->get();
        return view('produits.edit', compact('produit', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Produit $produit)
    {

        $validated = $request->validate([
            'nom' => 'required|string|max:150',
            'prix' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'stock' => 'required|integer|min:0',
            'stock_alerte' => 'required|integer|min:0',
            'categorie_id' => 'required|exists:categories,id',
        ], [
            'nom.required' => 'Le nom est obligatoire',
            'nom.max' => 'Le nom ne doit pas dépasser 100 caractères.',
            'prix.required' => 'Le prix est obligatoire',
            'prix.min' => 'Le prix ne peut pas être négatif.',
            'stock.required' => 'Le stock est obligatoire',
            'stock.min' => 'Le stock ne peut pas être négatif.',
            'stock_alerte.required' => 'Le stock alerte est obligatoire',
            'stock_alerte.min' => 'Le stock alerte ne peut pas être négatif.',
            'categorie_id.exists' => 'Cette catégorie n’existe pas.',

        ]);
        $produit->update($validated);
        return redirect()->route('produits.index')->with('succes', 'Produit modifié');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produit $produit)
    {
        $produit->delete();
        return redirect()->route('produits.index')->with('succes', 'produit supprimé');
    }
}
