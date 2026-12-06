 <div class="champ">
     <label for="nom">Nom catégorie</label>
     <input type="text" id="nom" name="nom" value="{{ old('nom', $categorie->nom ?? '') }}">
 </div>
 @error('nom')
     <p class="erreur">{{ $message }}</p>
 @enderror
