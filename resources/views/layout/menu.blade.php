<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titre', 'Stock maquis')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<nav>
    <a href="{{ route('accueil') }}">Accueil</a>
    <a href="{{ route('produits.index') }}">Produits</a>
    <a href="{{ route('categories.index') }}">Catégories</a>

    @auth
        <span class="nom-user">Bienvenue, {{ Auth::user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-deconnexion">Déconnexion</button>
        </form>
    @endauth

    @guest
        <a href="{{ route('login') }}">Connexion</a>
    @endguest
</nav>
<main>
    @if (session('succes'))
        <div class="alert alert-succes">
            {{ session('succes') }}
        </div>
    @endif
    @if (session('erreur'))
        <div class="alert alert-erreur">
            {{ session('erreur') }}
        </div>
    @endif
    @yield('contenu')
</main>

<body>

</body>

</html>
