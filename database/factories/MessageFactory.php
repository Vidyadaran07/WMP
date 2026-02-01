<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Message>
 */
class MessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sender_id' => \App\Models\User::factory(),
            'recipient_id' => \App\Models\User::factory(),
            'project_id' => fake()->optional()->randomElement([\App\Models\Project::factory()]),
            'message' => fake()->paragraph(),
            'is_read' => fake()->boolean(30), // 30% chance of being read
            'read_at' => fake()->optional()->dateTime(),
        ];
    }
}
