@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h1>{{ $title }}</h1>
        <a href="{{ route('dishes.index') }}" class="btn btn-outline-secondary align-self-center">&larr; К блюдам</a>
    </div>

    <div class="alert alert-info">
        Правило внешнего ключа для вашего варианта (N = 9, нечётный): <code>ON DELETE CASCADE</code> — при удалении раздела меню все связанные блюда также будут удалены.
    </div>

    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Название раздела</th>
                <th>Порядок сортировки</th>
                <th>Количество блюд</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($sections as $section)
                <tr>
                    <td>{{ $section->id }}</td>
                    <td>
                        <a href="{{ route('dishes.index', ['menu_section_id' => $section->id]) }}">
                            {{ $section->name }}
                        </a>
                    </td>
                    <td>{{ $section->sort_order }}</td>
                    <td><span class="badge bg-primary">{{ $section->dishes_count }}</span></td>
                    <td class="text-end">
                        <form method="POST" action="{{ route('menu-sections.destroy', $section) }}" class="d-inline"
                              onsubmit="return confirm('Внимание! Вместе с разделом «{{ $section->name }}» будут каскадно удалены связанные блюда ({{ $section->dishes_count }} шт.). Продолжить?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Удалить раздел</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-muted text-center">Разделов нет.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
