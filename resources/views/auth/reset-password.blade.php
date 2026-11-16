<x-public.auth>
    <form method="POST" action="{{ route('password.update') }}">
        @csrf

        <div>Vous avez déjà un compte ? <a href="{{ route('login') }}">Se connecter</a></div>

        <label for="password">Mot de passe</label>
        <input id="password" type="password" name="password">
        @error('password') <p>{{ $message }}</p> @enderror

        <label for="confirm_password">Confirmer le mot de passe</label>
        <input id="confirm_password" type="password" name="confirm_password">
        @error('confirm_password') <p>{{ $message }}</p> @enderror

        <button type="submit">Chnager le mot de passe</button>
    </form>
</x-public.auth>
