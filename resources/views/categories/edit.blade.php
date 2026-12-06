@extends('layout.menu')
@section('titre', 'Modifier catégorie')
@section('contenu')
    <h1 class="titre">Modifier {{ $categorie->nom }}</h1>
    <form action="{{ route('categories.update', $categorie) }}" class="formulaire" method="POST">
        @csrf
        @method('PUT')
        @include('categories._form')
        <button class="btn-ajouter" type="submit">Modifier</button>
    </form>
@endsection
