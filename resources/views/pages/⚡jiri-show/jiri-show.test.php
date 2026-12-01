<?php

use Livewire\Livewire;

it('renders successfully', function () {
    Livewire::test('pages::jiri-show')
        ->assertStatus(200);
});
