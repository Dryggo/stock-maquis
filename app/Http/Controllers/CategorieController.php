<?php

namespace App\Http\Controllers;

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
    public function store(Request $request)
    {
        $valideted = $request->validate(
            ['nom' => 'required|string|max:100|unique:categories,nom'],
            [
                'nom.required' => 'Nom obligatoire',
                'nom.max' => 'Le nom ne doit pas dépasser 100 caractères.',
                'nom.unique' => 'Cette catégorie existe déjà.'
            ]
        );
        Categorie::create($valideted);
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
    public function update(Request $request, Categorie $categorie)
    {
        $valideted = $request->validate(
            ['nom' => ['required', 'string', 'max:100', Rule::unique('categories', 'nom')->ignore($categorie->id)]],
            [
                'nom.required' => 'Nom obligatoire',
                'nom.max' => 'Le nom ne doit pas dépasser 100 caractères.',
                'nom.unique' => 'Cette catégorie existe déjà.'
            ]
        );

        $categorie->update($valideted);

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
