<!DOCTYPE html>
<html lang="fr">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>@yield('title', 'Task-manager')</title>
      <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    </head>
    <body>
        <nav class="ami">
            <ul class="nji">
                <li><a href="{{ url('/') }}">Accueil</a></li>
                @guest
                <li class="nav"><a href="/register">Inscription</a></li>
                <li class="nav"><a href="/login">Connexion</a></li>
                @endguest
                @auth
                 <!-- Liens visibles uniquement pour les utilisateurs connectés -->
                    <li>Bonjour, {{ Auth::user()->prenom }}</li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit">Déconnexion</button>
                        </form>
                    </li>
                @endauth 
            </ul>
</nav>
<div class="container" style="padding: 20px;">
        @yield('content')
</div>
</body>
</html>