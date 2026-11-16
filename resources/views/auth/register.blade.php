<x-public.auth>
    <form method="POST" action="{{ route('register.store') }}">
        @csrf

        <div>Vous avez déjà un compte ? <a href="{{ route('login') }}">Se connecter</a></div>

        <label for="firstName">Nom</label>
        <input id="firstName" type="text" name="firstName" value="{{ old('firstName') }}" required>
        @error('firstName') <p>{{ $message }}</p> @enderror

        <label for="lastName">Prénom</label>
        <input id="lastName" type="text" name="lastName" value="{{ old('lastName') }}" required>
        @error('lastName') <p>{{ $message }}</p> @enderror

        <label for="email">Adresse e-mail</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required>
        @error('email') <p>{{ $message }}</p> @enderror

        <label for="password">Mot de passe</label>
        <input id="password" type="password" name="password">

        <button type="submit">S'inscrire</button>
    </form>
</x-public.auth>
