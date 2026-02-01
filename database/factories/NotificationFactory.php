<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Notification>
 */
class NotificationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = ['message', 'bill', 'quotation', 'project', 'ticket', 'payment'];
        $type = fake()->randomElement($types);

        $titles = [
            'message' => 'New Message',
            'bill' => 'New Bill',
            'quotation' => 'New Quotation',
            'project' => 'Project Update',
            'ticket' => 'Support Ticket Reply',
            'payment' => 'Payment Confirmed',
        ];

        $messages = [
            'message' => 'You have a new message from ' . fake()->name(),
            'bill' => 'A new bill has been generated. Amount: ₹' . number_format(fake()->numberBetween(1000, 100000), 2),
            'quotation' => 'A new quotation has been sent to you. Amount: ₹' . number_format(fake()->numberBetween(5000, 500000), 2),
            'project' => 'Your project has been updated.',
            'ticket' => 'A new reply has been added to your support ticket.',
            'payment' => 'Your payment has been confirmed. Amount: ₹' . number_format(fake()->numberBetween(1000, 50000), 2),
        ];

        return [
            'user_id' => \App\Models\User::factory(),
            'type' => $type,
            'title' => $titles[$type],
            'message' => $messages[$type],
            'link' => fake()->optional()->url(),
            'is_read' => fake()->boolean(40), // 40% chance of being read
            'read_at' => fake()->optional()->dateTime(),
            'data' => fake()->optional()->array(),
        ];
    }
}
