@extends('layout.menu')

@section('titre', 'Accueil')

@section('contenu')
    <h1 class="titre">Bienvenue</h1>

    <a class="btn-categorie" href="{{ route('categories.create') }}">Ajouter une catégorie</a>
@endsection
