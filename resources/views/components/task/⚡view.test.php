<?php

use Livewire\Livewire;

it('renders successfully', function () {
    Livewire::test('task.view')
        ->assertStatus(200);
});
