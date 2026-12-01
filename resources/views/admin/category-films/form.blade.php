@extends('admin.layout')

@section('title', 'Добавить жанр фильму')

@section('content')
    <h1>Добавить жанр фильму</h1>
    <p class="muted">Фильм: {{ $film->name }}</p>
    <form class="panel form-panel" method="POST" action="{{ route('admin.films.categories.store', $film) }}">
        @csrf
        <label for="category_id">Жанр</label>
        <select id="category_id" name="category_id" required>
            <option value="">Выберите жанр</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category_id') <div class="field-error">{{ $message }}</div> @enderror
        @if ($categories->isEmpty()) <p class="muted">Нет доступных жанров для добавления.</p> @endif
        <div class="form-actions">
            <button class="button" type="submit" @disabled($categories->isEmpty())>Добавить</button>
            <a class="button secondary" href="{{ route('admin.films.categories.index', $film) }}">Отмена</a>
        </div>
    </form>
@endsection
