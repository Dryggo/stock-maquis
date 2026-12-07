@extends('layout.menu')

@section('contenu')
    <h1 class="titre">Connexion</h1>
    <form method="POST" action="{{ route('login') }}" class="formulaire">
        @csrf
        <div class="champ">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus>

        </div>
        @error('email')
            <p class="erreur">{{ $message }}</p>
        @enderror
        <div class="champ">
            <label for="password">Mot de passe</label>
            <input type="password" name="password" id="password" required>
        </div>

        <button class="btn-ajouter" type="submit">Se connecter</button>
    </form>
    <p>Vous n'avez pas de compte ? <a href="">Inscrivez-vous ici</a></p>
@endsection
