@extends('layouts.app')

@section('content')
    <h1>{{ $title }}</h1>

    <form method="GET" action="{{ route('catalog.index') }}" class="row g-2 mb-3">
        <div class="col-auto">
            <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Название блюда...">
        </div>
        <div class="col-auto">
            <select name="sort" class="form-select">
                <option value="name" @selected($sort === 'name')>По названию</option>
                <option value="price" @selected($sort === 'price')>По цене</option>
                <option value="calories" @selected($sort === 'calories')>По калорийности</option>
            </select>
        </div>
        <div class="col-auto"><button class="btn btn-secondary">Найти</button></div>
    </form>

    <table class="table">
        <tr>
            <th>№</th>
            <th>Код</th>
            <th>Название</th>
            <th>Раздел</th>
            <th>Вес, г</th>
            <th>Цена</th>
            <th>Веган</th>
        </tr>
        @forelse ($dishes as $dish)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $dish['code'] }}</td>
                <td>
                    <a href="{{ route('catalog.show', ['id' => $dish['id']]) }}">{{ $dish['name'] }}</a>
                </td>
                <td>
                    <a href="{{ route('catalog.section', ['section' => $dish['section']]) }}">{{ $dish['section'] }}</a>
                </td>
                <td>{{ $dish['weight_g'] }}</td>
                <td>{{ number_format($dish['price'], 2, ',', ' ') }} ₽</td>
                <td>
                    @if ($dish['is_vegan'])
                        <span class="badge bg-success">Веган</span>
                    @else
                        <span class="text-muted">Нет</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-muted">Ничего не найдено.</td>
            </tr>
        @endforelse
    </table>
@endsection
