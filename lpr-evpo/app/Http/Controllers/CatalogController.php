<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CatalogController extends Controller
{
    // Временное хранилище: в ЛПР № 19 его заменит база данных
    private function sections(): array
    {
        return [
            ['name' => 'Салаты', 'sort_order' => 1],
            ['name' => 'Супы', 'sort_order' => 2],
            ['name' => 'Горячие блюда', 'sort_order' => 3],
        ];
    }

    private function dishes(): array
    {
        return [
            [
                'id' => 1,
                'code' => 'SAL-101',
                'name' => 'Цезарь с курицей',
                'section' => 'Салаты',
                'weight_g' => 220,
                'price' => 520.00,
                'calories' => 340,
                'is_vegan' => false,
            ],
            [
                'id' => 2,
                'code' => 'SAL-102',
                'name' => 'Греческий салат',
                'section' => 'Салаты',
                'weight_g' => 250,
                'price' => 480.00,
                'calories' => 280,
                'is_vegan' => true,
            ],
            [
                'id' => 3,
                'code' => 'SOU-201',
                'name' => 'Борщ с говядиной',
                'section' => 'Супы',
                'weight_g' => 350,
                'price' => 390.00,
                'calories' => 410,
                'is_vegan' => false,
            ],
            [
                'id' => 4,
                'code' => 'HOT-301',
                'name' => 'Стейк рибай',
                'section' => 'Горячие блюда',
                'weight_g' => 320,
                'price' => 1290.00,
                'calories' => 820,
                'is_vegan' => false,
            ],
            [
                'id' => 5,
                'code' => 'HOT-302',
                'name' => 'Паста карбонара',
                'section' => 'Горячие блюда',
                'weight_g' => 280,
                'price' => 690.00,
                'calories' => 650,
                'is_vegan' => false,
            ],
        ]; // ровно ITEMS = 5 записей
    }

    // GET /catalog?q=...&sort=...
    public function index(Request $request)
    {
        $dishes = collect($this->dishes());
        $search = $request->query('q');

        if ($search) {
            $dishes = $dishes->filter(fn ($d) => mb_stripos($d['name'], $search) !== false);
        }

        $sort = $request->query('sort', 'name');
        if (in_array($sort, ['name', 'price', 'calories'], true)) {
            $dishes = $dishes->sortBy($sort);
        }

        return view('catalog.index', [
            'title' => 'Меню ресторана',
            'dishes' => $dishes,
            'search' => $search,
            'sort' => $sort,
        ]);
    }

    // GET /catalog/3
    public function show(int $id)
    {
        $dish = collect($this->dishes())->firstWhere('id', $id);
        abort_if(! $dish, 404);

        return view('catalog.show', ['title' => $dish['name'], 'dish' => $dish]);
    }

    // GET /catalog/code/SAL-101
    public function byCode(string $code)
    {
        $dish = collect($this->dishes())->firstWhere('code', $code);
        abort_if(! $dish, 404);

        return view('catalog.show', ['title' => $dish['name'], 'dish' => $dish]);
    }

    // GET /catalog/stats
    public function stats()
    {
        $dishes = collect($this->dishes());

        return view('catalog.stats', [
            'title' => 'Статистика меню',
            'count' => $dishes->count(),
            'avgPrice' => $dishes->avg('price'),
            'minPrice' => $dishes->min('price'),
            'maxPrice' => $dishes->max('price'),
        ]);
    }

    // GET /catalog/section/Салаты или /catalog/section
    public function bySection(?string $section = null)
    {
        if (! $section) {
            $sections = collect($this->sections())
                ->sortBy('sort_order')
                ->pluck('name')
                ->values();

            return view('catalog.sections', [
                'title' => 'Разделы меню',
                'sections' => $sections,
            ]);
        }

        $dishes = collect($this->dishes())->where('section', $section);

        return view('catalog.index', [
            'title' => "Блюда раздела: {$section}",
            'dishes' => $dishes,
            'search' => null,
            'sort' => 'name',
        ]);
    }
}
