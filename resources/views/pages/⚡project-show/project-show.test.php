<?php

use App\Models\Project;
use App\Models\User;
use Livewire\Livewire;

it('renders successfully', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create(['user_id' => $user->id]);

    Livewire::actingAs($user)
        ->test('pages::project-show', ['project' => $project])
        ->assertStatus(200);
});
