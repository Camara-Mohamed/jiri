<x-public.auth>
    <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-6">
        @csrf

        <h1 class="text-2xl font-normal text-black">Inscription</h1>

        <p class="text-sm text-gray-600">
            Vous avez déjà un compte ?
            <x-ui.link href="{{ route('login') }}">Se connecter</x-ui.link>
        </p>

        <x-form.input name="name" type="text" label="Nom" required />
        <x-form.input name="email" type="email" label="Adresse e-mail" required />
        <x-form.input name="password" type="password" label="Mot de passe" required />
        <x-form.input name="password_confirmation" type="password" label="Confirmer le mot de passe" required />

        <x-form.button type="submit">S'inscrire</x-form.button>
    </form>
</x-public.auth>
