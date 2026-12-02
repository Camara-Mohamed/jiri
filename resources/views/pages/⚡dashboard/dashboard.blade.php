<div>
    <h1>Dashboard</h1>

    <form action="{{ route('logout') }}" method="POST">
        @csrf

        <x-ui.button type="submit">
            Se Déconnecter
        </x-ui.button>
    </form>

    <h2>Les Jiris</h2>
    <ul>
        @forelse($this->jiris as $jiri)
            {{ $jiri->status->label() }}
            <li>{{ $jiri->title }} - {{ $jiri->date->format('d/m/Y') }} {{ $jiri->start_time }} - {{ $jiri->end_time }}
                | {{ $jiri->local }}
            </li>
            <a href="#">En savoir plus -></a>
        @empty
            <li>Il y'a aucun jiri.</li>
        @endforelse
    </ul>

    <h2>Les Projets</h2>
    <ul>
        @forelse($this->projects as $project)
            <div>
                <li>{{ $project->title }}</li>
                <p>{{ $project->description }}</p>

                <a href="#">En savoir plus -></a>
            </div>
        @empty
            <li>Il y'a aucun projet.</li>
        @endforelse
    </ul>

    <h2>Les Contacts</h2>
    <ul>
        @forelse($this->contacts as $contact)
            <li>{{ $contact->fullName() }} - {{ $contact->email }} | {{ $contact->matricule ?? '' }}</li>
        @empty
            <li>Il y'a aucun contact.</li>
        @endforelse
    </ul>
</div>
