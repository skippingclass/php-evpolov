@extends('layouts.app')

@section('content')
    <h1>{{ $dish['name'] }}</h1>

    <dl class="row">
        <dt class="col-sm-3">Код</dt>
        <dd class="col-sm-9">{{ $dish['code'] }}</dd>

        <dt class="col-sm-3">Раздел меню</dt>
        <dd class="col-sm-9">
            <a href="{{ route('catalog.section', ['section' => $dish['section']]) }}">{{ $dish['section'] }}</a>
        </dd>

        <dt class="col-sm-3">Вес</dt>
        <dd class="col-sm-9">{{ $dish['weight_g'] }} г</dd>

        <dt class="col-sm-3">Цена</dt>
        <dd class="col-sm-9">{{ number_format($dish['price'], 2, ',', ' ') }} ₽</dd>

        <dt class="col-sm-3">Калорийность</dt>
        <dd class="col-sm-9">{{ $dish['calories'] }} ккал</dd>

        <dt class="col-sm-3">Веганское блюдо</dt>
        <dd class="col-sm-9">
            @if ($dish['is_vegan'])
                <span class="badge bg-success">Веган</span>
            @else
                Нет
            @endif
        </dd>
    </dl>

    <a href="{{ route('catalog.index') }}">&larr; К меню</a>
@endsection
