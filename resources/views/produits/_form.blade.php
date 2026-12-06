{{-- Nom produit --}}
<div class="champ">
    <label for="nom">Nom produit</label>
    <input type="text" name="nom" id="nom" value="{{ old('nom', $produit->nom ?? '') }}">

</div>
@error('nom')
    <p class="erreur">{{ $message }}</p>
@enderror


{{-- prix produit --}}
<div class="champ">
    <label for="prix">Prix produit</label>
    <input type="text" name="prix" id="prix" value="{{ old('prix', $produit->prix ?? '') }}">

</div>
@error('prix')
    <p class="erreur">{{ $message }}</p>
@enderror


{{-- la categorie --}}
<div class="champ">
    <label for="categorie_id">Catégorie</label>

    <select name="categorie_id" id="categorie_id">
        @forelse ($categories as $categorie)
            <option value="{{ $categorie->id }}" @selected(old('categorie_id', $produit->categorie_id ?? null) == $categorie->id)>
                {{ $categorie->nom }}
            </option>
        @empty
            <a href="{{ route('categories.create') }}" class="btn-ajouter"></a>
        @endforelse
        <option value="41">Tous</option>
    </select>

</div>
@error('categorie_id')
    <p class="erreur">{{ $message }} </p>
@enderror

{{-- le stock actuelle --}}
<div class="champ">
    <label for="stock">Stock actuel</label>
    <input type="text" name="stock" id="stock" value="{{ old('stock', $produit->stock ?? '') }}">

</div>
@error('stock')
    <p class="erreur">{{ $message }}</p>
@enderror
{{-- le stock d'alerte --}}
<div class="champ">
    <label for="stock_alerte">Stock d'alerte</label>
    <input type="text" name="stock_alerte" id="stock_alerte"
        value="{{ old('stock_alerte', $produit->stock_alerte ?? '') }}">

</div>
@error('stock_alerte')
    <p class="erreur">{{ $message }}</p>
@enderror
{{-- Description --}}
<div class="champ">
    <label for="description">Description</label>
    <textarea type="text" name="description" id="description"
        value="{{ old('description', $produit->description ?? '') }}"></textarea>

</div>
