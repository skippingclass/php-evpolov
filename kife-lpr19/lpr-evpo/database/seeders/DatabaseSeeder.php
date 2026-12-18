<?php

namespace Database\Seeders;

use App\Models\Dish;
use App\Models\Ingredient;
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

        $ingredientNames = [
            'Томаты',
            'Пармезан',
            'Оливковое масло',
            'Чеснок',
            'Базилик',
            'Куриное филе',
            'Лосось',
            'Авокадо',
            'Шампиньоны',
            'Сливки',
        ];

        $ingredients = collect($ingredientNames)->map(
            fn (string $name) => Ingredient::create(['name' => $name])
        );

        $dishes = Dish::factory()
            ->count(21) // SEED = 21
            ->recycle($sections)
            ->create();

        foreach ($dishes as $dish) {
            $dish->ingredients()->attach(
                $ingredients->random(rand(2, 4))->pluck('id')->all()
            );
        }
    }
}
