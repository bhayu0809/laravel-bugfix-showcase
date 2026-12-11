<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'number' => 'ORD-'.fake()->unique()->numberBetween(1000, 9999),
            'customer_name' => fake()->name(),
            'status' => fake()->randomElement(['pending', 'paid', 'shipped']),
        ];
    }
}
