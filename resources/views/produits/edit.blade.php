@extends('layout.menu');
@section('titre', 'Modifier un produit')

@section('contenu')
    <p class="titre">Modifier {{ $produit->nom }}</p>

    <form class="formulaire" action="{{ route('produits.update', $produit) }}" method="POST">
        @csrf
        @method('PUT')
        @include('produits._form')
        <button type="submit" class="btn-ajouter">Modifier</button>
    </form>
@endsection
