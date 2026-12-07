@extends('layout.menu')

@section('titre', 'Page non trouvée')
@section('contenu')
    <h1 class="titre">404 - Page non trouvée</h1>
    <p>La page que vous recherchez n'existe pas.</p>
    <a href="{{ route('accueil') }}" class="btn btn-primary">Retour à l'accueil</a>
@endsection
