<?php

use Livewire\Livewire;

it('renders successfully', function () {
    Livewire::test('pages::contact-show')
        ->assertStatus(200);
});
