
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un compte - EquiGest</title>
</head>
<body>

    <h1>Créer un compte EquiGest</h1>

    @if ($errors->any())
        <div style="color: red;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <div>
            <label>Nom</label>
            <input type="text" name="nom" value="{{ old('nom') }}" required>
        </div>

        <div>
            <label>Prénom</label>
            <input type="text" name="prenom" value="{{ old('prenom') }}" required>
        </div>

        <div>
            <label>Email Gmail</label>
            <input type="email" name="email" value="{{ old('email') }}"
                   placeholder="exemple@gmail.com" required>
        </div>

        <div>
            <label>Mot de passe</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit">Créer mon compte</button>
    </form>

    <p>Vous avez déjà un compte ?
        <a href="{{ route('login') }}">Se connecter</a>
    </p>

</body>
</html>
