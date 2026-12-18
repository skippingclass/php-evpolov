<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MenuSection>
 */
class MenuSectionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $sections = [
            'Салаты',
            'Супы',
            'Горячие блюда',
            'Холодные закуски',
            'Горячие закуски',
            'Паста и ризотто',
            'Блюда на гриле',
            'Десерты',
            'Выпечка',
            'Гарниры',
            'Завтраки',
            'Напитки',
            'Авторские блюда',
            'Постное меню',
            'Детское меню',
        ];

        return [
            'name' => fake()->unique()->randomElement($sections),
            'sort_order' => fake()->numberBetween(1, 20),
        ];
    }
}
