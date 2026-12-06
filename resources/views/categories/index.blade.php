@extends('layout.menu')
@section('titre', 'Liste des categories')
@section('contenu')
    <h1 class="titre">Liste des catégories</h1>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Actions</th>
            </tr>
        </thead>
        @forelse ($categories as $categorie)
            <tr>
                <td>{{ $categorie->id }}</td>
                <td>{{ $categorie->nom }}</td>
                <td><a href="{{ route('categories.edit', $categorie) }}" class="btn-modifier">Modifier</a>
                    <form action="{{ route('categories.destroy', $categorie) }}"
                        onsubmit="return confirm('Supprimer ce produit ?')" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-supprimer">Supprimer</button>
                    </form>
                </td>
            </tr>
        @empty
            <p>Aucune catégorie</p>
        @endforelse
    </table>
@endsection
