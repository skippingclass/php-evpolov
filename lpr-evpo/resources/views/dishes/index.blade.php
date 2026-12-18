@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h1>{{ $title }}</h1>
        <a href="{{ route('dishes.create') }}" class="btn btn-success align-self-center">+ Добавить</a>
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-auto">
            <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Поиск по названию...">
        </div>
        <div class="col-auto">
            <button class="btn btn-secondary">Найти</button>
        </div>
    </form>

    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Название</th>
                <th>Раздел меню</th>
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
                    <td colspan="8" class="text-muted text-center">Записей не найдено.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $dishes->links() }}
@endsection
