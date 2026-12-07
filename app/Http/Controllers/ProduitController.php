<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;
use App\Models\Produit;
use App\Http\Requests\ProduitRequest;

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
    public function store(ProduitRequest $request)
    {

        //pour l'insertion des donnees
        Produit::create($request->validated());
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
    public function update(ProduitRequest $request, Produit $produit)
    {


        $produit->update($request->validated());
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
