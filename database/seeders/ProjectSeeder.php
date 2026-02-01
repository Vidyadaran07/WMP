<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\ProjectTask;
use App\Models\ProjectFile;
use App\Models\User;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clients = User::where('role', 'user')->take(5)->get();

        foreach ($clients as $client) {
            $project = Project::factory()->create([
                'user_id' => $client->id,
                'status' => fake()->randomElement(['planning', 'in_progress', 'on_hold']),
            ]);

            // Add tasks
            ProjectTask::factory()->count(5)->create([
                'project_id' => $project->id,
            ]);

            // Add files
            ProjectFile::factory()->count(3)->create([
                'project_id' => $project->id,
            ]);
        }
    }
}

