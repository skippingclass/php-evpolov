<?php

namespace Database\Seeders;

use App\Models\Dish;
use App\Models\MenuSection;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $sections = MenuSection::factory()->count(3)->create(); // PARENTS = 3

        Dish::factory()
            ->count(21) // SEED = 21
            ->recycle($sections)
            ->create();
    }
}
