<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProjectFile>
 */
class ProjectFileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'project_id' => \App\Models\Project::factory(),
            'uploaded_by' => \App\Models\User::factory(),
            'name' => fake()->word() . '.' . fake()->randomElement(['pdf', 'doc', 'docx', 'xlsx', 'jpg', 'png']),
            'file_path' => 'projects/' . fake()->uuid() . '.' . fake()->fileExtension(),
            'file_type' => fake()->mimeType(),
            'file_size' => fake()->numberBetween(1024, 10485760), // 1KB to 10MB
            'description' => fake()->optional()->sentence(),
        ];
    }
}
