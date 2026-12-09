<?php

use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component {
    public \App\Models\Task $task;

    public function update(string $name) {
        $this->task->update(['name'=>$name]);
    }
};
?>

<div>
    <input name="name" wire:blur="update($event.target.value)" value="{{$this->task->name}}">
</div>
