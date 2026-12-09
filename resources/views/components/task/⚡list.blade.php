<?php

use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component {
    public int $projectId;

    #[Computed]
    public function project(): Project
    {
        return Project::query()->find($this->projectId);
    }

    #[Computed]
    public function tasks(): Collection
    {
        return tap($this->project)->load(['tasks' => fn($builder) => $builder->orderBy('tasks.priority')])->tasks;
    }

    public function taskSort(int $taskId, int $priority): void
    {
        $moved = $this->tasks->firstWhere('id', $taskId);
        $this->saveOrdering(tap($this->tasks->reject(fn($task) => $task->id === $taskId)->values())->splice($priority, 0, [$moved]));

        $this->refreshTasks();
    }

    private function saveOrdering(?SupportCollection $tasks = null) {
        $tasks ??= $this->tasks;
        $tasks->each(fn($task, $priority) => $task->update(['priority' => $priority]));
    }

    #[\Livewire\Attributes\On('task.delete')]
    public function handleDeletion(): void
    {
        $this->saveOrdering();
        $this->refreshTasks();
    }

    private function refreshTasks():void
    {
        unset($this->tasks);
    }

    public function addTask(string $name): void
    {
        $this->project->tasks()->create([
            'name' => $name,
            'priority' => $this->project->tasks->max('priority') + 1
        ]);

        $this->refreshTasks();
    }
};
?>

<div>
    <div>Tasks for <select wire:model.live="projectId">
            @foreach( Project::all() as $project)
                <option value="{{$project->id}}">{{$project->name}}</option>
            @endforeach
        </select>
    </div>
    <table>
        <tbody wire:sort="taskSort">
        @forelse ($this->tasks as $task)
            <livewire:task.row wire:key="task-row-{{$task->id}}" :task=$task
                               :position="$task->priority"></livewire:task.row>
        @empty
            <tr>
                <td colspan="100%">No tasks in {{$this->project->name}}</td>
            </tr>
        @endforelse
        <tr><td>+</td><td><input name="newTask" type="text" wire:keydown.enter="addTask($event.target.value); $event.target.value = ''"></td><td></td></tr>
        </tbody>
    </table>
    <hr width="100%">
    <div class="text-xs">
        Press `enter` to submit a new task in the row marked with a + symbol.
    </div>
    <div class="text-xs">
        Click the trash bin to remove a task.
    </div>
    <div class="text-xs">
        Drag any task to re-order priority.
    </div>
    <div class="text-xs">
        Task names are fully editable.
    </div>
</div>
