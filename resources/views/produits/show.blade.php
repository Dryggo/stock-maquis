@extends('layout.menu')

@section('titre', 'Detail produit')

@section('contenu')
    <h1 class="titre">Nom : {{ $produit->nom }} (ID : #{{ $produit->id }}) </h1>

    <div class="sous-element">
        <p class="prix">Prix: {{ $produit->prix }} FCFA </p>
        @if ($produit->description)
            <p class="description">Description : {{ $produit->description }}</p>
        @endif

        @if ($produit->stock > 0)
            <p class="stock">Stock: {{ $produit->stock }} Kg </p>
        @else
            <p class="rupture">En rupture</p>
        @endif

        <p class="categorie">Categorie: {{ $produit->categorie->nom }}</p>
    </div>
    <a href="{{ route('produits.index') }}" class="retour">← Retour</a>
@endsection
