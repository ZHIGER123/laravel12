@extends('admin.layout')

@section('title', $category->exists ? 'Изменить жанр' : 'Добавить жанр')

@section('content')
    <h1>{{ $category->exists ? 'Изменить жанр' : 'Добавить жанр' }}</h1>
    <form class="panel form-panel" method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
        @csrf
        @if ($category->exists) @method('PUT') @endif
        <label for="name">Название жанра</label>
        <input id="name" name="name" maxlength="150" value="{{ old('name', $category->name) }}" required>
        @error('name') <div class="field-error">{{ $message }}</div> @enderror
        <label for="parent_id">Родительский жанр</label>
        <select id="parent_id" name="parent_id">
            <option value="">Без родителя</option>
            @foreach ($parents as $parent)
                <option value="{{ $parent->id }}" @selected((string) old('parent_id', $category->parent_id) === (string) $parent->id)>{{ $parent->name }}</option>
            @endforeach
        </select>
        @error('parent_id') <div class="field-error">{{ $message }}</div> @enderror
        <div class="form-actions">
            <button class="button" type="submit">Сохранить</button>
            <a class="button secondary" href="{{ route('admin.categories.index') }}">Отмена</a>
        </div>
    </form>
@endsection
