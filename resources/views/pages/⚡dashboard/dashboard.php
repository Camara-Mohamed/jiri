<?php

use App\Enums\JiriStatus;
use App\Models\Contact;
use App\Models\Jiri;
use App\Models\Project;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Dashboard')]
class extends Component
{
    #[On('jiri-saved')]
    public function refresh(): void {}

    /**
     * @return Collection<int, Jiri>
     */
    #[Computed]
    public function jiris(): Collection
    {
        return auth()->user()->jiris()
            ->latest('date')
            ->take(3)
            ->get();
    }

    /**
     * @return Collection<int, Jiri>
     */
    #[Computed]
    public function currentJiris(): Collection
    {
        return auth()->user()->jiris()
            ->where('status', JiriStatus::Running)
            ->latest('date')
            ->take(3)
            ->get();
    }

    /**
     * @return Collection<int, Contact>
     */
    #[Computed]
    public function contacts(): Collection
    {
        return auth()->user()->contacts()->get();
    }

    /**
     * @return Collection<int, Project>
     */
    #[Computed]
    public function projects(): Collection
    {
        return auth()->user()->projects()->latest()->take(3)->get();
    }
};
