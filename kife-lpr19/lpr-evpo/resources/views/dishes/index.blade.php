@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h1>{{ $title }}</h1>
        <a href="{{ route('dishes.create') }}" class="btn btn-success align-self-center">+ Добавить</a>
    </div>

    <form method="GET" class="row g-2 mb-3 align-items-center">
        <div class="col-auto">
            <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Поиск по названию...">
        </div>
        <div class="col-auto">
            <select name="menu_section_id" class="form-select">
                <option value="">Все разделы меню</option>
                @foreach ($sections as $section)
                    <option value="{{ $section->id }}" @selected(request('menu_section_id') == $section->id)>
                        {{ $section->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <select name="is_vegan" class="form-select">
                <option value="">Все блюда</option>
                <option value="1" @selected(request('is_vegan') === '1')>Только веганские</option>
                <option value="0" @selected(request('is_vegan') === '0')>Не веганские</option>
            </select>
        </div>
        <div class="col-auto">
            <button class="btn btn-secondary">Применить</button>
        </div>
        @if (request()->hasAny(['q', 'menu_section_id', 'is_vegan']))
            <div class="col-auto">
                <a href="{{ route('dishes.index') }}" class="btn btn-outline-secondary">Сбросить</a>
            </div>
        @endif
    </form>

    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Название</th>
                <th>Раздел меню</th>
                <th>Ингредиенты</th>
                <th>Вес</th>
                <th>Калории</th>
                <th>Цена</th>
                <th>Веган</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($dishes as $dish)
                <tr>
                    <td>{{ $dish->id }}</td>
                    <td>{{ $dish->name }}</td>
                    <td>{{ $dish->menuSection->name }}</td>
                    <td>
                        @forelse ($dish->ingredients as $ingredient)
                            <span class="badge bg-info text-dark">{{ $ingredient->name }}</span>
                        @empty
                            <span class="text-muted small">—</span>
                        @endforelse
                    </td>
                    <td>{{ $dish->weight_g }} г</td>
                    <td>{{ $dish->calories }} ккал</td>
                    <td>{{ number_format((float) $dish->price, 2, ',', ' ') }} ₽</td>
                    <td>
                        @if ($dish->is_vegan)
                            <span class="badge bg-success">Да</span>
                        @else
                            <span class="badge bg-secondary">Нет</span>
                        @endif
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('dishes.edit', $dish) }}" class="btn btn-sm btn-outline-primary">Изменить</a>
                        <form method="POST" action="{{ route('dishes.destroy', $dish) }}" class="d-inline"
                              onsubmit="return confirm('Удалить запись?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Удалить</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-muted text-center">Записей не найдено.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $dishes->links() }}
@endsection
