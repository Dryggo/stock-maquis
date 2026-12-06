@extends('layout.menu')

@section('titre', 'Tous les produits')

@section('contenu')
    <h1 class="titre">Liste des produits</h1>
    <a href="{{ route('produits.create') }}" class="btn-ajouter">Ajouter un produit</a>

    <div class="carousel">
        @forelse ($produits as $produit)
            <article class="carte-produit">
                <div class="image-boite">
                    <img src="{{ asset('assets/images/casque.png') }}" alt="image du produit">
                    @if ($produit->stock <= 0)
                        <span class="badge">En rupture</span>
                    @endif
                </div>
                <div class="infos">
                    <h3><a class="lien-carte" href="{{ route('produits.show', $produit) }}">{{ $produit->nom }}
                        </a>
                    </h3>
                    <div class="prix-stock">
                        <p class="prix"> {{ $produit->prix }} FCFA</p>
                        @if ($produit->stock > 0)
                            <p>{{ $produit->stock }}</p>
                        @else
                            <p class="rupture">En rupture</p>
                        @endif
                    </div>
                    <p>catégorie: {{ $produit->categorie->nom }}</p>
                    <div class="actions">
                        <a href="{{ route('produits.edit', $produit) }}" class="btn-modifier">Modifier</a>

                        <form action="{{ route('produits.destroy', $produit) }}" method="POST"
                            onsubmit="return confirm('Supprimer ce produit ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-supprimer">Supprimer</button>
                        </form>
                    </div>
                    <button class="btn-panier">Ajouter au panier</button>
                </div>
            </article>
        @empty
            <p>Aucun produit disponible</p>
        @endforelse
    </div>
@endsection
