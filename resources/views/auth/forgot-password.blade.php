<x-public.auth>
    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div>Retourner à la page de connexion ? <a href="{{ route('login') }}">Se connecter</a></div>

        <label for="email">Nom</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required>
        @error('email') <p>{{ $message }}</p> @enderror

        <button type="submit">S'inscrire</button>
    </form>
</x-public.auth>
