@extends('layouts.menu')
@section('titre', 'Détails du produit')

@section('contenu')
<a class="retour" href="{{ route('produits.index') }}"> ← Retour à la liste des produits</a>
<h2 class="nom-produit">{{ $produit['nom'] }} (ID: #{{ $id }})</h2>
<div class="sous-element">
    <p class="prix-produit"><strong>Prix:</strong> {{ $produit['prix'] }}</p>
    <p class="description-produit"><strong>Description:</strong> {{ $produit['description'] }}</p>
    @if($produit['stock'] === 0)
    <p style="color:red;"><strong>Rupture de stock</strong></p>
    @else
    <p class="stock-produit"><strong>Stock disponible:</strong> {{ $produit['stock'] }}</p>
    @endif
</div>
@endsection
