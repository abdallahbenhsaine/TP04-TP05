<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <!-- Rend la page adaptée aux écrans mobiles -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- @yield('title') : chaque vue enfant remplit ce titre avec @section('title', '...') -->
    <title>@yield('title') - Gestion commerciale</title>

    <style>
        /* Style simple commun à toutes les pages */
        body  { font-family: Arial, sans-serif; margin: 0; background: #f4f6f9; }
        nav   { background: #2c3e50; padding: 15px; }
        nav a { color: #fff; margin-right: 20px; text-decoration: none; font-weight: bold; }
        nav a:hover { text-decoration: underline; }
        main  { padding: 25px; }
        table { border-collapse: collapse; width: 100%; background: #fff; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th    { background: #34495e; color: #fff; }
    </style>
</head>
<body>
    <!-- Menu de navigation commun.
         route('nom') génère l'URL à partir du NOM de la route (défini dans routes/web.php),
         donc si l'URL change un jour, les liens restent corrects. -->
    <nav>
        <a href="{{ route('fournisseurs') }}">Fournisseurs</a>
        <a href="{{ route('articles') }}">Articles</a>
        <a href="{{ route('clients') }}">Clients</a>
        <a href="{{ route('commandes') }}">Commandes</a>
    </nav>

    <main>
        <!-- @yield('content') : emplacement où chaque vue injecte son contenu
             grâce à @section('content') ... @endsection -->
        @yield('content')
    </main>
</body>
</html>