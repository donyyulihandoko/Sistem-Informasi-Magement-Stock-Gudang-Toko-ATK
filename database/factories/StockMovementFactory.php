<?php

namespace Database\Factories;

use App\Models\Item;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<StockMovement>
 */
class StockMovementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $beforeStock = 10;
        $quantity = 5;

        return [
            'item_id' => Item::factory(),
            'user_id' => User::factory(),
            'type' => 'in',
            'quantity' => $quantity,
            'before_stock' => $beforeStock,
            'after_stock' => $beforeStock + $quantity,
            'note' => fake()->optional()->sentence(),
            'idempotency_key' => (string) Str::uuid(),
        ]; 
    
    }

    public function out(int $quantity = 3, int $beforeStock = 10): static
    {
        return $this->state(fn (): array => [
            'type' => 'out',
            'quantity' => $quantity,
            'before_stock' => $beforeStock,
            'after_stock' => max(0, $beforeStock - $quantity),
        ]);
    }

    public function adjustment(int $quantity = 2, int $beforeStock = 10): static
    {
        return $this->state(fn (): array => [
            'type' => 'adjustment',
            'quantity' => $quantity,
            'before_stock' => $beforeStock,
            'after_stock' => $beforeStock + $quantity,
        ]);
    }
}
