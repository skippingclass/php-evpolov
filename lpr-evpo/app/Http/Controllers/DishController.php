<?php

namespace App\Http\Controllers;

use App\Http\Requests\DishRequest;
use App\Models\Dish;
use App\Models\Ingredient;
use App\Models\MenuSection;
use Illuminate\Http\Request;

class DishController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Dish::with(['menuSection', 'ingredients']);

        if ($search = $request->query('q')) {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($sectionId = $request->query('menu_section_id')) {
            $query->where('menu_section_id', (int) $sectionId);
        }

        if ($request->filled('is_vegan')) {
            $query->where('is_vegan', (bool) $request->query('is_vegan'));
        }

        $query->orderBy('name'); // SORT: А→Я (N = 9, нечётный)

        return view('dishes.index', [
            'title' => 'Блюда',
            'dishes' => $query->paginate(4)->withQueryString(), // PER_PAGE = 4
            'sections' => MenuSection::orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dishes.form', [
            'title' => 'Новое блюдо',
            'dish' => new Dish(),
            'sections' => MenuSection::orderBy('sort_order')->orderBy('name')->get(),
            'ingredients' => Ingredient::orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(DishRequest $request)
    {
        $data = $request->validated();
        $ingredientIds = $data['ingredients'] ?? [];
        unset($data['ingredients']);

        $dish = Dish::create($data);
        $dish->ingredients()->sync($ingredientIds);

        return redirect()
            ->route('dishes.index')
            ->with('status', "Добавлено: {$dish->name} (id {$dish->id})");
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dish $dish)
    {
        $dish->load('ingredients');

        return view('dishes.form', [
            'title' => 'Редактирование блюда',
            'dish' => $dish,
            'sections' => MenuSection::orderBy('sort_order')->orderBy('name')->get(),
            'ingredients' => Ingredient::orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DishRequest $request, Dish $dish)
    {
        $data = $request->validated();
        $ingredientIds = $data['ingredients'] ?? [];
        unset($data['ingredients']);

        $dish->update($data);
        $dish->ingredients()->sync($ingredientIds);

        return redirect()
            ->route('dishes.index')
            ->with('status', "Изменения сохранены: {$dish->name}");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dish $dish)
    {
        $name = $dish->name;
        $dish->delete();

        return redirect()
            ->route('dishes.index')
            ->with('status', "Удалено: {$name}");
    }
}
