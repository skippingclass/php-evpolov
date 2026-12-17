@extends('layouts.app')

@section('content')
    <h1>{{ $title }}</h1>

    <dl class="row">
        <dt class="col-sm-4">Количество блюд</dt>
        <dd class="col-sm-8">{{ $count }}</dd>

        <dt class="col-sm-4">Средняя цена</dt>
        <dd class="col-sm-8">{{ number_format($avgPrice, 2, ',', ' ') }} ₽</dd>

        <dt class="col-sm-4">Минимальная цена</dt>
        <dd class="col-sm-8">{{ number_format($minPrice, 2, ',', ' ') }} ₽</dd>

        <dt class="col-sm-4">Максимальная цена</dt>
        <dd class="col-sm-8">{{ number_format($maxPrice, 2, ',', ' ') }} ₽</dd>
    </dl>

    <a href="{{ route('catalog.index') }}">&larr; К меню</a>
@endsection
