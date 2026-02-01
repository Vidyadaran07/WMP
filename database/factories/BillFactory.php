<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Bill>
 */
class BillFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $items = [
            [
                'name' => fake()->words(3, true),
                'qty' => fake()->numberBetween(1, 10),
                'price' => fake()->numberBetween(1000, 50000),
            ],
            [
                'name' => fake()->words(3, true),
                'qty' => fake()->numberBetween(1, 5),
                'price' => fake()->numberBetween(500, 20000),
            ],
        ];

        $subtotal = collect($items)->sum(function($item) {
            return $item['qty'] * $item['price'];
        });

        $taxRate = 18;
        $tax = round($subtotal * ($taxRate / 100), 2);
        $total = round($subtotal + $tax, 2);

        return [
            'bill_number' => 'BL-' . strtoupper(fake()->unique()->bothify('#########')),
            'user_id' => \App\Models\User::factory(),
            'description' => fake()->optional()->paragraph(),
            'items' => $items,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
            'status' => fake()->randomElement(['pending', 'paid', 'cancelled']),
            'due_date' => fake()->dateTimeBetween('now', '+15 days'),
        ];
    }
}
