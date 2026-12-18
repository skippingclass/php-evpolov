@extends('layouts.app')

@section('content')
    <h1 class="mb-3">{{ $title }}</h1>

    <form method="POST" class="col-lg-8"
          action="{{ $dish->exists ? route('dishes.update', $dish) : route('dishes.store') }}">
        @csrf
        @if ($dish->exists)
            @method('PUT')
        @endif

        <div class="mb-3">
            <label class="form-label" for="menu_section_id">Раздел меню</label>
            <select id="menu_section_id" name="menu_section_id"
                    class="form-select @error('menu_section_id') is-invalid @enderror">
                @foreach ($sections as $section)
                    <option value="{{ $section->id }}"
                        @selected(old('menu_section_id', $dish->menu_section_id) == $section->id)>
                        {{ $section->name }}
                    </option>
                @endforeach
            </select>
            @error('menu_section_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="name">Название блюда</label>
            <input id="name" type="text" name="name" value="{{ old('name', $dish->name) }}"
                   class="form-control @error('name') is-invalid @enderror">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="description">Описание</label>
            <textarea id="description" name="description" rows="3"
                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $dish->description) }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label" for="weight_g">Вес (г)</label>
                <input id="weight_g" type="number" name="weight_g" value="{{ old('weight_g', $dish->weight_g) }}"
                       class="form-control @error('weight_g') is-invalid @enderror">
                @error('weight_g')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label" for="price">Цена (₽)</label>
                <input id="price" type="number" step="0.01" name="price" value="{{ old('price', $dish->price) }}"
                       class="form-control @error('price') is-invalid @enderror">
                @error('price')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label" for="calories">Калорийность (ккал)</label>
                <input id="calories" type="number" name="calories" value="{{ old('calories', $dish->calories) }}"
                       class="form-control @error('calories') is-invalid @enderror">
                @error('calories')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-check mb-3">
            <input id="is_vegan" type="checkbox" name="is_vegan" value="1" class="form-check-input"
                   @checked(old('is_vegan', $dish->is_vegan))>
            <label class="form-check-label" for="is_vegan">Веганское блюдо</label>
        </div>

        @php
            $selectedIngredients = old('ingredients', $dish->exists ? $dish->ingredients->pluck('id')->all() : []);
        @endphp
        <div class="mb-3">
            <label class="form-label d-block">Ингредиенты (M:N)</label>
            <div class="d-flex flex-wrap gap-3">
                @foreach ($ingredients as $ingredient)
                    <div class="form-check">
                        <input id="ing-{{ $ingredient->id }}" type="checkbox" name="ingredients[]"
                               value="{{ $ingredient->id }}" class="form-check-input"
                               @checked(in_array($ingredient->id, $selectedIngredients))>
                        <label class="form-check-label" for="ing-{{ $ingredient->id }}">{{ $ingredient->name }}</label>
                    </div>
                @endforeach
            </div>
            @error('ingredients')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-primary">Сохранить</button>
            <a href="{{ route('dishes.index') }}" class="btn btn-outline-secondary">Отмена</a>
        </div>
    </form>
@endsection
