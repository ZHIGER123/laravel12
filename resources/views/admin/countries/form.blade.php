@extends('admin.layout')

@section('title', $country->exists ? 'Изменить страну' : 'Добавить страну')

@section('content')
    <h1>{{ $country->exists ? 'Изменить страну' : 'Добавить страну' }}</h1>
    <p class="muted">Название страны — до 50 символов.</p>
    <form class="panel form-panel" method="POST" action="{{ $country->exists ? route('admin.countries.update', $country) : route('admin.countries.store') }}">
        @csrf
        @if ($country->exists) @method('PUT') @endif
        <label for="name">Название</label>
        <input id="name" name="name" maxlength="50" value="{{ old('name', $country->name) }}" required>
        @error('name') <div class="field-error">{{ $message }}</div> @enderror
        <div class="form-actions">
            <button class="button" type="submit">Сохранить</button>
            <a class="button secondary" href="{{ route('admin.countries.index') }}">Отмена</a>
        </div>
    </form>
@endsection
