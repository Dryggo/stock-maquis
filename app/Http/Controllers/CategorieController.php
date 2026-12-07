<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategorieRequest;
use Illuminate\Http\Request;
use App\Models\Categorie;
use Illuminate\Validation\Rule;

class CategorieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Categorie::all();
        return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategorieRequest $request)
    {

        Categorie::create($request->validated());
        return redirect()->route('categories.index')->with('succes', 'catégorie ajoutée');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Categorie $categorie)
    {
        //
        return view('categories.edit', compact('categorie'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategorieRequest $request, Categorie $categorie)
    {


        $categorie->update($request->validated());

        return redirect()->route('categories.index')->with('succes', 'catégorie modifiée');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categorie $categorie)
    {
        if ($categorie->produits()->exists()) {
            return back()->with('erreur', 'Impossible de supprimer une catégorie qui contient des produits.');
        }
        $categorie->delete();

        return redirect()->route('categories.index')->with('succes', 'catégorie supprimée');
    }
}
