<x-public.auth>
    <form method="POST" action="{{ route('password.update') }}">
        @csrf

        <h1>Nouveau mot de passe</h1>

        <input type="hidden" name="token" value="{{ request()->route('token') }}">

        <div>Vous avez déjà un compte ? <a href="{{ route('login') }}">Se connecter</a></div>

        <label for="email">Adresse e-mail</label>
        <input id="email" type="email" name="email" value="{{ old('email', request('email')) }}" required autocomplete="email">
        @error('email') <p>{{ $message }}</p> @enderror

        <label for="password">Nouveau mot de passe</label>
        <input id="password" type="password" name="password" required autocomplete="new-password">
        @error('password') <p>{{ $message }}</p> @enderror

        <label for="password_confirmation">Confirmer le mot de passe</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">

        <button type="submit">Changer le mot de passe</button>
    </form>
</x-public.auth>
