<?php

namespace App\Http\Controllers;

use App\Models\Dish;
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
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dish $dish)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dish $dish)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dish $dish)
    {
        //
    }
}
