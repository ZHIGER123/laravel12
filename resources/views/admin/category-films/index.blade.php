@extends('admin.layout')

@section('title', 'Жанры фильма')

@section('content')
    <div class="page-heading">
        <div><h1>Жанры фильма</h1><p class="muted">Фильм: {{ $film->name }}</p></div>
        <a class="button" href="{{ route('admin.films.categories.create', $film) }}">Добавить жанр</a>
    </div>
    @if (session('status')) <div class="notice success">{{ session('status') }}</div> @endif
    <section class="panel table-wrap">
        <table>
            <thead><tr><th>Жанр</th><th>Действия</th></tr></thead>
            <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td>{{ $category->name }}</td>
                    <td class="actions">
                        <form method="POST" action="{{ route('admin.films.categories.destroy', [$film, $category]) }}" onsubmit="return confirm('Удалить жанр у фильма?')">
                            @csrf @method('DELETE')
                            <button class="button danger small" type="submit">Удалить</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="2" class="empty">У фильма пока нет жанров.</td></tr>
            @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $categories->links() }}</div>
    </section>
    <div class="form-actions"><a class="button secondary" href="{{ route('admin.films.index') }}">К списку фильмов</a></div>
@endsection
