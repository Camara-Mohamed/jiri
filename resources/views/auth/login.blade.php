<x-public.auth>
    <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-6">
        @csrf

        <h1 class="text-2xl font-normal text-black">Connexion</h1>

        <p class="text-sm text-gray-600">
            Vous n'avez pas de compte ?
            <x-ui.link href="{{ route('register') }}">S'inscrire</x-ui.link>
        </p>

        <x-form.status />

        <x-form.input name="email" type="email" label="Adresse e-mail" required />
        <x-form.input name="password" type="password" label="Mot de passe" required />

        <div class="flex items-center justify-between gap-4">
            <x-form.checkbox name="remember" label="Se souvenir de moi" />
            <x-ui.link href="{{ route('password.request') }}">Mot de passe oublié ?</x-ui.link>
        </div>

        <x-form.button type="submit">Se connecter</x-form.button>
    </form>
</x-public.auth>
