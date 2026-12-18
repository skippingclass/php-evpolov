@extends('layouts.app')

@section('content')
    <h1>{{ $title }}</h1>

    <ul class="list-group col-md-6 mb-3">
        @forelse ($sections as $section)
            <li class="list-group-item">
                <a href="{{ route('catalog.section', ['section' => $section]) }}">{{ $section }}</a>
            </li>
        @empty
            <li class="list-group-item text-muted">Разделов нет.</li>
        @endforelse
    </ul>

    <a href="{{ route('catalog.index') }}">&larr; К меню</a>
@endsection
