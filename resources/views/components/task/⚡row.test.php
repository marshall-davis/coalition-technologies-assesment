<?php

use Livewire\Livewire;

it('renders successfully', function () {
    Livewire::test('task.row')
        ->assertStatus(200);
});
