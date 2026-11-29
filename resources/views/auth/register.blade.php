<x-public.auth>
    <form method="POST" action="{{ route('register.store') }}">
        @csrf

        <h1>Inscription</h1>

        <div>Vous avez déjà un compte ? <a href="{{ route('login') }}">Se connecter</a></div>

        <label for="name">Nom</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" required>
        @error('name') <p>{{ $message }}</p> @enderror

        <label for="email">Adresse e-mail</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required>
        @error('email') <p>{{ $message }}</p> @enderror

        <label for="password">Mot de passe</label>
        <input id="password" type="password" name="password" required>
        @error('password') <p>{{ $message }}</p> @enderror

        <label for="password_confirmation">Confirmer le mot de passe</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required>

        <button type="submit">S'inscrire</button>
    </form>
</x-public.auth>
