<?php

use App\Models\Contact;
use App\Models\User;
use Livewire\Livewire;

it('renders successfully', function () {
    $user = User::factory()->create();
    $contact = Contact::factory()->create(['user_id' => $user->id]);

    Livewire::actingAs($user)
        ->test('pages::contact-show', ['contact' => $contact])
        ->assertStatus(200);
});
