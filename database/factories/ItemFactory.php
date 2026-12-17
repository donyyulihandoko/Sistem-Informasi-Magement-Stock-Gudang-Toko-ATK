<?php

namespace Database\Factories;

use App\Models\Item;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Item>
 */
class ItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
       return [
            'code' => 'ATK-' . fake()->unique()->numerify('###'),
            'name' => fake()->words(3, true),
            'unit' => fake()->randomElement(['pcs', 'rim', 'pak', 'box']),
            'min_stock' => fake()->numberBetween(5, 20),
            'current_stock' => 0,
        ];
    } 
}
