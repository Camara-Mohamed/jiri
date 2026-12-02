<x-public.auth>
    <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-6">
        @csrf

        <h1 class="text-2xl font-normal text-black">Mot de passe oublié</h1>

        <p class="text-sm text-gray-600">
            Retourner à la page de connexion ?
            <x-ui.link href="{{ route('login') }}">Se connecter</x-ui.link>
        </p>

        <x-form.status />

        <x-form.input name="email" type="email" label="Adresse e-mail" required />

        <x-form.button type="submit">Envoyer le lien de réinitialisation</x-form.button>
    </form>
</x-public.auth>
