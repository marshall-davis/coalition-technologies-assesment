<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Project::factory()
            ->has(Task::factory(5)->sequence(fn ($sequence) => ['priority' => $sequence->index]))
            ->create();
        Project::factory()
            ->has(Task::factory(5)->sequence(fn ($sequence) => ['priority' => $sequence->index]))
            ->create();
    }
}
