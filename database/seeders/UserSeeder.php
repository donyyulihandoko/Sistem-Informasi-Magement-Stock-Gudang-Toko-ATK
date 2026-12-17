<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->super_admin()->create();
        User::factory()->staff_1()->create();
        User::factory()->staff_2()->create();
        User::factory()->staff_3()->create();
    }
}
