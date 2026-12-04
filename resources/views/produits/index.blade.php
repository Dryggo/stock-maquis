@extends('layouts.menu')
@section('titre', 'Page des produits')

@section('contenu')
<h1 class="titre">Liste des produits</h1>
<div>
    <table border="1">
        <thead>
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Prix</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($produits as $produit)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $produit['nom'] }}</td>
                <td>{{ $produit['prix'] }}</td>
                <td>
                    @if($produit['stock'] === 0)
                    <span style="color:red;">Rupture</span>
                    @else
                    <span style="color:green;">{{ $produit['stock'] }}</span>
                    @endif
                </td>
                <td> <a href="{{ route('produits.show',['id'=>$produit['id']]) }}">Voir</a> </td>
            </tr>
            @empty
            <tr colspan="4">
                <td>Aucun produit disponible</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection