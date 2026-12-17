<?php

namespace Tests\Feature;

use Tests\TestCase;

class CatalogTest extends TestCase
{
    public function test_catalog_page_shows_dishes(): void
    {
        $this->get('/catalog')
            ->assertOk()
            ->assertSee('Меню ресторана')
            ->assertSee('Цезарь с курицей')
            ->assertSee('SAL-101')
            ->assertSee('Веган');
    }

    public function test_dish_page_shows_all_fields(): void
    {
        $this->get('/catalog/5')
            ->assertOk()
            ->assertSee('Паста карбонара')
            ->assertSee('HOT-302')
            ->assertSee('280 г')
            ->assertSee('690,00 ₽')
            ->assertSee('650 ккал')
            ->assertSee('Горячие блюда');
    }

    public function test_missing_dish_returns_404(): void
    {
        $this->get('/catalog/6')->assertNotFound();
    }

    public function test_non_numeric_id_is_not_matched(): void
    {
        $this->get('/catalog/abc')->assertNotFound();
    }

    public function test_dish_can_be_found_by_code(): void
    {
        $this->get('/catalog/code/SOU-201')
            ->assertOk()
            ->assertSee('Борщ с говядиной');
    }

    public function test_code_is_case_sensitive(): void
    {
        $this->get('/catalog/code/sou-201')->assertNotFound();
    }

    public function test_sections_page_and_section_filter(): void
    {
        $this->get('/catalog/section')
            ->assertOk()
            ->assertSee('Разделы меню')
            ->assertSee('Салаты')
            ->assertSee('Супы');

        $this->get('/catalog/section/Салаты')
            ->assertOk()
            ->assertSee('Блюда раздела: Салаты')
            ->assertSee('Цезарь с курицей')
            ->assertDontSee('Борщ с говядиной');
    }

    public function test_stats_page(): void
    {
        $this->get('/catalog/stats')
            ->assertOk()
            ->assertSee('Количество блюд')
            ->assertSee('674,00 ₽')
            ->assertSee('390,00 ₽')
            ->assertSee('1 290,00 ₽');
    }

    public function test_hello_route_accepts_cyrillic(): void
    {
        $this->get('/hello/Владислав')
            ->assertOk()
            ->assertSee('Привет, Владислав!');
    }

    public function test_feedback_form_redirects_with_status(): void
    {
        $this->post('/feedback', [
            'name' => 'Владислав',
            'message' => '<b>жирный</b>',
        ])
            ->assertRedirect(route('feedback.form'));

        $this->get('/feedback')
            ->assertOk()
            ->assertSee('Спасибо, Владислав!')
            ->assertSee('&lt;b&gt;жирный&lt;/b&gt;', false);
    }
}
