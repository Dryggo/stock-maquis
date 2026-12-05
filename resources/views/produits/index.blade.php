@extends('layout.menu')

@section('titre', 'Tous les produits')

@section('contenu')
    <h1 class="titre">Liste des produits</h1>
    <table border="2">
        <thead>
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Prix</th>
                <th>Quantité</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($produits as $produit)
                <tr>
                    <td>{{ $produit['id'] }}</td>
                    <td>{{ $produit['nom'] }}</td>
                    <td>{{ $produit['prix'] }}</td>
                    <td>{{ $produit['stock'] }}</td>
                    <td><a href="{{ route('produits.show', ['id' => $produit['id']]) }}">Voir</a> </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Aucun produit disponible</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
