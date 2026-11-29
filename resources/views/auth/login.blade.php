<x-public.auth>
    <form method="POST" action="{{ route('login.store') }}">
        @csrf

        <h1 class="text-black text-2xl font-normal">Connexion</h1>

        <div class="text-gray-600 text-sm font-normal">Vous n'avez pas de compte ? <a href="{{ route('register')
        }}" class="text-green-500 text-sm underline font-normal">S'inscrire</a></div>

        <label for="email" class="text-sm text-black font-semibold">
            Adresse e-mail
            <abbr title="Requis" class="text-red-600">*</abbr>
        </label>
        <input class="text-gray-600 px-4 py-3 self-stretch bg-white rounded-2xl inline-flex items-center justify-center
        text-sm font-normal hover:border-green-400 focus:border-green-600"
               id="email" type="email"
               name="email"
               value="{{ old
        ('email') }}"
               required>
        @error('email') <p>{{ $message }}</p> @enderror

        <label for="password">
            Mot de passe
            <abbr title="Requis" class="text-red-600">*</abbr>
        </label>
        <input id="password" type="password" name="password" required>
        @error('password') <p>{{ $message }}</p> @enderror

        <label><input type="checkbox" name="remember"> Se souvenir de moi</label>

        <a href="{{ route('password.request') }}">Mot de passe oublié ?</a>

        <button type="submit" class="inline-flex justify-center items-center px-4 py-3 bg-green-600 rounded-2xl
        font-semibold text-white text-sm">Se
            connecter
        </button>
    </form>
</x-public.auth>
