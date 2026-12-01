@extends('admin.layout')

@section('title', $film->exists ? 'Изменить фильм' : 'Добавить фильм')

@section('content')
    <h1>{{ $film->exists ? 'Изменить фильм' : 'Добавить фильм' }}</h1>
    <form class="panel form-panel" method="POST" action="{{ $film->exists ? route('admin.films.update', $film) : route('admin.films.store') }}">
        @csrf
        @if ($film->exists) @method('PUT') @endif
        <label for="name">Название фильма</label>
        <input id="name" name="name" maxlength="150" value="{{ old('name', $film->name) }}" required>
        @error('name') <div class="field-error">{{ $message }}</div> @enderror

        <label for="country_id">Страна</label>
        <select id="country_id" name="country_id" required>
            <option value="">Выберите страну</option>
            @foreach ($countries as $country)
                <option value="{{ $country->id }}" @selected((string) old('country_id', $film->country_id) === (string) $country->id)>{{ $country->name }}</option>
            @endforeach
        </select>
        @error('country_id') <div class="field-error">{{ $message }}</div> @enderror

        <label for="duration">Длительность (минуты)</label>
        <input id="duration" name="duration" type="number" min="1" max="65535" value="{{ old('duration', $film->duration) }}" required>
        @error('duration') <div class="field-error">{{ $message }}</div> @enderror

        <label for="year_of_issue">Год выпуска</label>
        <input id="year_of_issue" name="year_of_issue" type="number" min="1901" max="2155" value="{{ old('year_of_issue', $film->year_of_issue) }}" required>
        @error('year_of_issue') <div class="field-error">{{ $message }}</div> @enderror

        <label for="age">Возрастное ограничение</label>
        <input id="age" name="age" type="number" min="0" max="255" value="{{ old('age', $film->age) }}" required>
        @error('age') <div class="field-error">{{ $message }}</div> @enderror

        <label for="link_img">Ссылка на постер (необязательно)</label>
        <input id="link_img" name="link_img" type="url" maxlength="255" value="{{ old('link_img', $film->link_img) }}">
        @error('link_img') <div class="field-error">{{ $message }}</div> @enderror

        <label for="link_kinopoisk">Ссылка на Кинопоиск (необязательно)</label>
        <input id="link_kinopoisk" name="link_kinopoisk" type="url" maxlength="255" value="{{ old('link_kinopoisk', $film->link_kinopoisk) }}">
        @error('link_kinopoisk') <div class="field-error">{{ $message }}</div> @enderror

        <label for="link_video">Ссылка на видео</label>
        <input id="link_video" name="link_video" type="url" maxlength="255" value="{{ old('link_video', $film->link_video) }}" required>
        @error('link_video') <div class="field-error">{{ $message }}</div> @enderror

        <div class="form-actions">
            <button class="button" type="submit">Сохранить</button>
            <a class="button secondary" href="{{ route('admin.films.index') }}">Отмена</a>
        </div>
    </form>
@endsection
