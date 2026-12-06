@extends('layout.menu')
@section('titre', 'Ajout d\'un produit')

@section('contenu')
    <h1 class="titre">Nouveau Produit</h1>
    <form class="formulaire" action="{{ route('produits.store') }}" method="POST">
        @csrf
        @include('produits._form')
        <button type="submit" class="btn-ajouter">Enregistrer</button>
    </form>
@endsection
