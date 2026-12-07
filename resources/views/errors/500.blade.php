@extends('layout.menu')

@section('titre', 'Erreur interne')
@section('contenu')
    <h1 class="titre">500 - Erreur interne</h1>
    <p>Une erreur est survenue sur le serveur.</p>
    <a href="{{ route('accueil') }}" class="btn btn-primary">Retour à l'accueil</a>
@endsection
