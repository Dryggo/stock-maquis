@extends('layout.menu')

@section('titre', 'Tous les produits')

@section('contenu')
    <h1 class="titre">Liste des produits</h1>
    {{-- <table border="2">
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
    </table> --}}
    <div class="carousel">
        @forelse ($produits as $produit)
            <article class="carte-produit">
                <img src="{{ asset('assets/images/casque.png') }}" alt="image du produit">
                <div class="infos">
                    <h3><a class="lien-carte"
                            href="{{ route('produits.show', ['id' => $produit['id']]) }}">{{ $produit['nom'] }}
                        </a>
                    </h3>
                    <div class="prix-stock">
                        <p class="prix"> {{ $produit['prix'] }} FCFA</p>
                        @if ($produit['stock'] > 0)
                            <p>{{ $produit['stock'] }}</p>
                        @else
                            <p class="rupture">En rupture</p>
                        @endif
                    </div>
                    <button class="btn-panier">Ajouter au panier</button>
                </div>
            </article>
        @empty
            <p>Aucun produit disponible</p>
        @endforelse
    </div>
@endsection
