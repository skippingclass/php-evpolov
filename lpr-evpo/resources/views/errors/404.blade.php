@extends('layouts.app', ['title' => '404 — Страница не найдена'])

@section('content')
    <div class="py-5 text-center">
        <h1 class="display-4">404</h1>
        <p class="lead">Страница не найдена.</p>
        <p>
            Запрошенный путь:
            <code>{{ request()->path() }}</code>
        </p>
        <p class="text-muted">Евполов Владислав, П-24-67б</p>
        <a href="{{ route('catalog.index') }}" class="btn btn-primary">&larr; К каталогу</a>
    </div>
@endsection
