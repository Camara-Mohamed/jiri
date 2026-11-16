<x-public.auth>
    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div>Vous avez déjà un compte ? <a href="{{ route('login') }}">Se connecter</a></div>

        <label for="email">Adresse e-mail</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required>
        @error('email') <p>{{ $message }}</p> @enderror

        <button type="submit">Verifier l'adresse e-mail</button>
    </form>
</x-public.auth>
