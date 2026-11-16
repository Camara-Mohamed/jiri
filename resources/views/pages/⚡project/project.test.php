<?php

use Livewire\Livewire;

it('renders successfully', function () {
    Livewire::test('pages::project')
        ->assertStatus(200);
});
