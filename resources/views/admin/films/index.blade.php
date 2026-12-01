@extends('admin.layout')

@section('title', 'Фильмы')

@section('content')
    <div class="page-heading">
        <div><h1>Фильмы</h1><p class="muted">Каталог фильмов с фильтрацией по стране и жанру.</p></div>
        <a class="button" href="{{ route('admin.films.create') }}">Добавить фильм</a>
    </div>
    @if (session('status')) <div class="notice success">{{ session('status') }}</div> @endif
    <form class="filters" method="GET" action="{{ route('admin.films.index') }}">
        <label for="country_id">Страна
            <select id="country_id" name="country_id">
                <option value="">Все страны</option>
                @foreach ($countries as $country)
                    <option value="{{ $country->id }}" @selected((string) ($filters['country_id'] ?? '') === (string) $country->id)>{{ $country->name }}</option>
                @endforeach
            </select>
        </label>
        <label for="category_id">Жанр
            <select id="category_id" name="category_id">
                <option value="">Все жанры</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) ($filters['category_id'] ?? '') === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </label>
        <button class="button" type="submit">Применить</button>
        <a class="button secondary" href="{{ route('admin.films.index') }}">Сбросить</a>
    </form>
    <section class="panel table-wrap">
        <table>
            <thead><tr><th>Фильм</th><th>Страна</th><th>Год</th><th>Длительность</th><th>Возраст</th><th>Жанры</th><th>Отзывы и оценки</th><th>Действия</th></tr></thead>
            <tbody>
            @forelse ($films as $film)
                <tr>
                    <td>
                        <a class="film-title-link" href="{{ route('admin.films.show', $film) }}">{{ $film->name }}</a>
                        <a class="film-open-link" href="{{ route('admin.films.show', $film) }}">Открыть карточку →</a>
                    </td>
                    <td>{{ $film->country->name }}</td>
                    <td>{{ $film->year_of_issue }}</td>
                    <td>{{ $film->duration }} мин.</td>
                    <td>{{ $film->age }}+</td>
                    <td>
                        @forelse ($film->categories as $category)
                            {{ $loop->first ? '' : ', ' }}{{ $category->name }}
                        @empty
                            —
                        @endforelse
                    </td>
                    <td class="actions">
                        <a class="button secondary small" href="{{ route('admin.films.reviews.index', $film) }}">Отзывы</a>
                        <a class="button secondary small" href="{{ route('admin.films.ratings.index', $film) }}">Оценки</a>
                    </td>
                    <td class="actions">
                        <a class="button small" href="{{ route('admin.films.show', $film) }}">Подробнее</a>
                        <a class="button secondary small" href="{{ route('admin.films.categories.index', $film) }}">Жанры</a>
                        <a class="button secondary small" href="{{ route('admin.films.edit', $film) }}">Изменить</a>
                        <form method="POST" action="{{ route('admin.films.destroy', $film) }}" onsubmit="return confirm('Удалить фильм?')">
                            @csrf @method('DELETE')
                            <button class="button danger small" type="submit">Удалить</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="empty">Фильмов по заданным условиям не найдено.</td></tr>
            @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $films->links() }}</div>
    </section>
@endsection
