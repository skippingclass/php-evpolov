<?php

namespace Tests\Feature;

use App\Models\Dish;
use App\Models\Ingredient;
use App\Models\MenuSection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DishCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_lists_dishes_paginated_by_four_and_sorted_by_name(): void
    {
        $section = MenuSection::create(['name' => 'Салаты', 'sort_order' => 1]);
        foreach (['Яблочный салат', 'Авокадо боул', 'Борщ', 'Греческий салат', 'Цезарь'] as $name) {
            Dish::create([
                'menu_section_id' => $section->id,
                'name' => $name,
                'weight_g' => 250,
                'price' => 450,
                'calories' => 320,
                'is_vegan' => false,
            ]);
        }

        $response = $this->get(route('dishes.index'));

        $response->assertOk();
        $response->assertSee('Авокадо боул');
        $response->assertSee('Борщ');
        $response->assertSee('Греческий салат');
        $response->assertSee('Цезарь');
        $response->assertDontSee('Яблочный салат');
    }

    public function test_store_creates_dish_and_redirects_with_status(): void
    {
        $section = MenuSection::create(['name' => 'Супы', 'sort_order' => 1]);

        $response = $this->post(route('dishes.store'), [
            'menu_section_id' => $section->id,
            'name' => 'Уха по-царски',
            'description' => 'Наваристый рыбный суп',
            'weight_g' => 350,
            'price' => 590.50,
            'calories' => 280,
            'is_vegan' => '0',
        ]);

        $response->assertRedirect(route('dishes.index'));
        $response->assertSessionHas('status');
        $this->assertDatabaseHas('dishes', [
            'name' => 'Уха по-царски',
            'menu_section_id' => $section->id,
            'weight_g' => 350,
            'is_vegan' => false,
        ]);
    }

    public function test_validation_rejects_invalid_data(): void
    {
        $response = $this->from(route('dishes.create'))->post(route('dishes.store'), [
            'menu_section_id' => 9999,
            'name' => 'А',
            'weight_g' => 5,
            'price' => -10,
            'calories' => 9999,
        ]);

        $response->assertRedirect(route('dishes.create'));
        $response->assertSessionHasErrors([
            'menu_section_id',
            'name',
            'weight_g',
            'price',
            'calories',
        ]);
    }

    public function test_update_modifies_dish_keeping_same_name(): void
    {
        $section = MenuSection::create(['name' => 'Горячее', 'sort_order' => 1]);
        $dish = Dish::create([
            'menu_section_id' => $section->id,
            'name' => 'Паста Карбонара',
            'weight_g' => 280,
            'price' => 650,
            'calories' => 620,
            'is_vegan' => false,
        ]);

        $response = $this->put(route('dishes.update', $dish), [
            'menu_section_id' => $section->id,
            'name' => 'Паста Карбонара',
            'description' => 'Обновлённый рецепт',
            'weight_g' => 300,
            'price' => 690,
            'calories' => 640,
            'is_vegan' => '1',
        ]);

        $response->assertRedirect(route('dishes.index'));
        $this->assertDatabaseHas('dishes', [
            'id' => $dish->id,
            'weight_g' => 300,
            'price' => '690.00',
            'is_vegan' => true,
        ]);
    }

    public function test_destroy_deletes_dish(): void
    {
        $section = MenuSection::create(['name' => 'Десерты', 'sort_order' => 1]);
        $dish = Dish::create([
            'menu_section_id' => $section->id,
            'name' => 'Тирамису',
            'weight_g' => 150,
            'price' => 420,
            'calories' => 390,
            'is_vegan' => false,
        ]);

        $response = $this->delete(route('dishes.destroy', $dish));

        $response->assertRedirect(route('dishes.index'));
        $this->assertDatabaseMissing('dishes', ['id' => $dish->id]);
    }

    public function test_filters_by_section_and_vegan_flag(): void
    {
        $salads = MenuSection::create(['name' => 'Салаты', 'sort_order' => 1]);
        $soups = MenuSection::create(['name' => 'Супы', 'sort_order' => 2]);

        Dish::create([
            'menu_section_id' => $salads->id,
            'name' => 'Овощной салат',
            'weight_g' => 200,
            'price' => 350,
            'calories' => 150,
            'is_vegan' => true,
        ]);
        Dish::create([
            'menu_section_id' => $salads->id,
            'name' => 'Цезарь с курицей',
            'weight_g' => 240,
            'price' => 520,
            'calories' => 420,
            'is_vegan' => false,
        ]);
        Dish::create([
            'menu_section_id' => $soups->id,
            'name' => 'Томатный суп',
            'weight_g' => 300,
            'price' => 380,
            'calories' => 190,
            'is_vegan' => true,
        ]);

        $response = $this->get(route('dishes.index', [
            'menu_section_id' => $salads->id,
            'is_vegan' => '1',
        ]));

        $response->assertOk();
        $response->assertSee('Овощной салат');
        $response->assertDontSee('Цезарь с курицей');
        $response->assertDontSee('Томатный суп');
    }

    public function test_ingredients_sync_on_store_and_update(): void
    {
        $section = MenuSection::create(['name' => 'Паста', 'sort_order' => 1]);
        $tomato = Ingredient::create(['name' => 'Томаты']);
        $basil = Ingredient::create(['name' => 'Базилик']);
        $cheese = Ingredient::create(['name' => 'Пармезан']);

        $this->post(route('dishes.store'), [
            'menu_section_id' => $section->id,
            'name' => 'Паста Помодоро',
            'weight_g' => 270,
            'price' => 490,
            'calories' => 480,
            'is_vegan' => '1',
            'ingredients' => [$tomato->id, $basil->id],
        ])->assertRedirect(route('dishes.index'));

        $dish = Dish::where('name', 'Паста Помодоро')->firstOrFail();
        $this->assertEqualsCanonicalizing([$tomato->id, $basil->id], $dish->ingredients->pluck('id')->all());

        $this->put(route('dishes.update', $dish), [
            'menu_section_id' => $section->id,
            'name' => 'Паста Помодоро',
            'weight_g' => 270,
            'price' => 510,
            'calories' => 520,
            'is_vegan' => '0',
            'ingredients' => [$cheese->id],
        ])->assertRedirect(route('dishes.index'));

        $dish->refresh();
        $this->assertEquals([$cheese->id], $dish->ingredients->pluck('id')->all());
    }

    public function test_menu_sections_index_and_cascade_destroy(): void
    {
        $section = MenuSection::create(['name' => 'Гриль', 'sort_order' => 1]);
        Dish::create([
            'menu_section_id' => $section->id,
            'name' => 'Стейк Рибай',
            'weight_g' => 300,
            'price' => 1650,
            'calories' => 720,
            'is_vegan' => false,
        ]);

        $this->get(route('menu-sections.index'))
            ->assertOk()
            ->assertSee('Гриль')
            ->assertSee('1');

        $this->delete(route('menu-sections.destroy', $section))
            ->assertRedirect(route('menu-sections.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('menu_sections', ['id' => $section->id]);
        $this->assertDatabaseCount('dishes', 0);
    }
}
