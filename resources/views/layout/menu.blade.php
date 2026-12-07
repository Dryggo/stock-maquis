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