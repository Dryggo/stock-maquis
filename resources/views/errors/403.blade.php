@extends('layout.menu')

@section('titre', 'Accès refusé')
@section('contenu')
    <h1 class="titre">403 - Accès refusé</h1>
    <p>Vous n'avez pas la permission d'accéder à cette page.</p>
    <a href="{{ route('accueil') }}" class="btn btn-primary">Retour à l'accueil</a>
@endsection
