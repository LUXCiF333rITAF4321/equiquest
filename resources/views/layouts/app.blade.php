<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EQUIGUEST - @yield('title', 'Espace Gestionnaire')</title>
    <link rel="stylesheet" href="{{ asset('css/equiquest.css') }}">
</head>
<body>

    <!-- En-tête commun -->
    <header class="navbar">
        <a href="{{ url('/gestionnaire/dashboard') }}" class="logo">EQUIGUEST</a>

        <div class="nav-right">
            <!-- Onglets des espaces -->
            <nav class="nav-tabs">
                <a href="{{ url('/gestionnaire/dashboard') }}" class="nav-tab active">Gestionnaire</a>
                <a href="#" class="nav-tab">Moniteur</a>
                <a href="#" class="nav-tab">Cavalier</a>
            </nav>

            <!-- Email et rôle de l'utilisateur connecté -->
            @auth
                <span class="user-info">{{ Auth::user()->email }} · {{ Auth::user()->role }}</span>

                <!-- Bouton Déconnexion -->
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn-logout">Déconnexion</button>
                </form>
            @endauth
        </div>
    </header>

    <!-- Contenu spécifique de chaque page -->
    <main class="container">
        @yield('content')
    </main>

</body>
</html>