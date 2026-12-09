<?php

use Livewire\Component;

new class extends Component {
    public \App\Models\Task $task;
    #[\Livewire\Attributes\Reactive]
    public int $position;

    public function delete(): void
    {
        $this->task->delete();
        $this->dispatch('task.delete');
    }
};
?>

<tr wire:sort:item="{{$this->task->id}}">
    <td>{{$position + 1}}</td>
    <td>
        <livewire:task.view :task=$task></livewire:task.view>
    </td>
    <td wire:click="delete()">🗑︎</td>
</tr>
