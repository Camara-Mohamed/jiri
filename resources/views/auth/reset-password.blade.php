<x-public.auth>
    <form method="POST" action="{{ route('password.update') }}" class="flex flex-col gap-6">
        @csrf

        <h2 class="text-2xl font-normal text-black">Nouveau mot de passe</h2>

        <input type="hidden" name="token" value="{{ request()->route('token') }}">

        <p class="text-sm text-gray-600">
            Vous avez déjà un compte ?
            <x-ui.link href="{{ route('login') }}">Se connecter</x-ui.link>
        </p>

        <x-form.input name="email" type="email" label="Adresse e-mail" required />
        <x-form.input name="password" type="password" label="Nouveau mot de passe" required />
        <x-form.input name="password_confirmation" type="password" label="Confirmer le mot de passe" required />

        <x-form.button type="submit">Changer le mot de passe</x-form.button>
    </form>
</x-public.auth>
