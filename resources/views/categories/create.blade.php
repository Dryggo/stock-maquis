@extends('layout.menu')
@section('titre', 'Ajout d\'une categorie')

@section('contenu')
    <form action="{{ route('categories.store') }}" method="POST">
        @csrf
        @include('categories._form')
        <button type="submit" class="btn-ajouter">Enregistrer</button>

    </form>
@endsection
