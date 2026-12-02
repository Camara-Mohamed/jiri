<div>
    <x-ui.titles.h2>Dashboard</x-ui.titles.h2>

    <form action="{{ route('logout') }}" method="POST">
        @csrf

        <x-form.button type="submit" variant="secondary">
            Se Déconnecter
        </x-form.button>
    </form>

    <x-ui.titles.h3>Les Jiris</x-ui.titles.h3>
    <ul>
        @forelse($this->jiris as $jiri)
            <li>
                <x-ui.tag variant="primary">{{ $jiri->status->label() }}</x-ui.tag>
                <x-ui.titles.h4>{{ $jiri->title }}</x-ui.titles.h4>
                <x-ui.contents.p>{{ $jiri->formattedDateText() }} | {{ $jiri->formattedTimeStartAndEnd() }} | {{ $jiri->local
                }}</x-ui.contents.p>
                <a href="#">En savoir plus -></a>
            </li>
        @empty
            <li>Il y'a aucun jiri.</li>
        @endforelse
    </ul>

    <x-ui.titles.h3>Les Projets</x-ui.titles.h3>
    <ul>
        @forelse($this->projects as $project)
            <li>
                <x-ui.titles.h4>{{ $project->title }}</x-ui.titles.h4>
                <x-ui.contents.p>{{ $project->description }}</x-ui.contents.p>
                <a href="#">En savoir plus -></a>
            </li>
        @empty
            <li>Il y'a aucun projet.</li>
        @endforelse
    </ul>

    <x-ui.titles.h3>Les Contacts</x-ui.titles.h3>
    <ul>
        @forelse($this->contacts as $contact)
            <li>
                {{ $contact->fullName() }} - {{ $contact->email }}

                @if($contact->matricule)
                    <x-ui.tag variant="info">
                        {{ $contact->matricule }}
                    </x-ui.tag>
                @endif
            </li>
        @empty
            <li>
                <x-ui.contents.p>Il y'a aucun contact.</x-ui.contents.p>
            </li>
        @endforelse
    </ul>
</div>
