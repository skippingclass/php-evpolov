<?php

namespace App\Http\Controllers;

use App\Http\Requests\DishRequest;
use App\Models\Dish;
use App\Models\MenuSection;
use Illuminate\Http\Request;

class DishController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Dish::with('menuSection');

        if ($search = $request->query('q')) {
            $query->where('name', 'like', "%{$search}%");
        }

        $query->orderBy('name'); // SORT: А→Я (N = 9, нечётный)

        return view('dishes.index', [
            'title' => 'Блюда',
            'dishes' => $query->paginate(4)->withQueryString(), // PER_PAGE = 4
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
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(DishRequest $request)
    {
        $dish = Dish::create($request->validated());

        return redirect()
            ->route('dishes.index')
            ->with('status', "Добавлено: {$dish->name} (id {$dish->id})");
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dish $dish)
    {
        return view('dishes.form', [
            'title' => 'Редактирование блюда',
            'dish' => $dish,
            'sections' => MenuSection::orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DishRequest $request, Dish $dish)
    {
        $dish->update($request->validated());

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
