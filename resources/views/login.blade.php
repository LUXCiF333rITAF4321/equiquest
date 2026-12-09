<h1>Connexion</h1>

<form method="POST" action="/login">
    @csrf
    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email">
    <input type="password" name="password" placeholder="Mot de passe">
    <button type="submit">Se connecter</button>
</form>

@error('email')
    <p style="color:red">{{ $message }}</p>
@enderror