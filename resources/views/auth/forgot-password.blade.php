<x-public.auth>
    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <h1>Mot de passe oublié</h1>

        <div>Retourner à la page de connexion ? <a href="{{ route('login') }}">Se connecter</a></div>

        <label for="email">Adresse e-mail</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
        @error('email') <p>{{ $message }}</p> @enderror

        <button type="submit">Envoyer le lien de réinitialisation</button>
    </form>
</x-public.auth>
