<?php

namespace Database\Factories;

use App\Models\MenuSection;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Dish>
 */
class DishFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $dishes = [
            'Цезарь с курицей',
            'Греческий салат',
            'Салат с тунцом и авокадо',
            'Тёплый салат с баклажанами',
            'Салат Капрезе',
            'Борщ с говядиной',
            'Тыквенный крем-суп',
            'Том Ям с креветками',
            'Грибной суп-пюре',
            'Солянка мясная сборная',
            'Стейк из лосося на гриле',
            'Паста Карбонара',
            'Ризотто с белыми грибами',
            'Бефстроганов с пюре',
            'Куриная грудка су-вид',
            'Утиная ножка конфи',
            'Рататуй по-провански',
            'Овощи гриль с песто',
            'Котлеты из индейки на пару',
            'Свиные рёбра BBQ',
            'Тирамису классический',
            'Чизкейк Нью-Йорк',
            'Яблочный штрудель',
            'Панна-котта с манго',
            'Шоколадный фондан',
            'Брускетта с томатами',
            'Тартар из говядины',
            'Хумус с тёплой питой',
            'Жульен с курицей и грибами',
            'Фокачча с розмарином',
        ];

        return [
            'menu_section_id' => MenuSection::factory(),
            'name' => fake()->unique()->randomElement($dishes),
            'description' => fake()->optional(0.8)->realText(120),
            'weight_g' => fake()->numberBetween(120, 550),
            'price' => fake()->randomFloat(2, 180, 1890),
            'calories' => fake()->numberBetween(90, 950),
            'is_vegan' => fake()->boolean(30),
        ];
    }
}
