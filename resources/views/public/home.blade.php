<x-layout.app title="Accueil">
    <h1>Page d'Accueil</h1>

    @auth
        <a href="{{ route('dashboard') }}">Aller sur le Dashboard</a>
    @else
        <a href="{{ route('login') }}">Se connecter</a>
        <a href="{{ route('register') }}">S'inscrire</a>
    @endauth
</x-layout.app>
