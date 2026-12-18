<?php

namespace App\Http\Controllers;

use App\Models\MenuSection;

class MenuSectionController extends Controller
{
    public function index()
    {
        $sections = MenuSection::withCount('dishes')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('menu-sections.index', [
            'title' => 'Разделы меню (БД)',
            'sections' => $sections,
        ]);
    }

    public function destroy(MenuSection $menuSection)
    {
        $name = $menuSection->name;
        $dishesCount = $menuSection->dishes()->count();
        $menuSection->delete(); // ON_DELETE = cascade (N = 9, нечётный)

        return redirect()
            ->route('menu-sections.index')
            ->with('status', "Раздел «{$name}» удалён (каскадно удалено блюд: {$dishesCount}).");
    }
}
