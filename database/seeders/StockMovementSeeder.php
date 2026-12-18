<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Item;
use App\Models\StockMovement;
use App\Models\User;

class StockMovementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::query()->first();
        $item = Item::query()->first();

        // Mutasi masuk (default factory)
        StockMovement::factory()->create([
            'item_id' => $item->id,
            'user_id' => $user->id,
            'before_stock' => 10,
            'quantity' => 5,
            'after_stock' => 15,
        ]);

        // Mutasi keluar (state out)
        StockMovement::factory()
            ->out(quantity: 3, beforeStock: 15)
            ->create([
                'item_id' => $item->id,
                'user_id' => $user->id,
            ]);

        // Koreksi stok (state adjustment)
        // StockMovement::factory()
        //     ->adjustment(quantity: -2, beforeStock: 12)
        //     ->create([
        //         'item_id' => $item->id,
        //         'user_id' => $user->id,
        //     ]);
    }
}
