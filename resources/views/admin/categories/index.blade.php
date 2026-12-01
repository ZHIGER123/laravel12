@extends('admin.layout')

@section('title', 'Жанры')

@section('content')
    <div class="page-heading">
        <div><h1>Жанры</h1><p class="muted">Иерархический справочник жанров фильмов.</p></div>
        <a class="button" href="{{ route('admin.categories.create') }}">Добавить жанр</a>
    </div>
    @if (session('status')) <div class="notice success">{{ session('status') }}</div> @endif
    <section class="panel table-wrap">
        <table>
            <thead><tr><th>Жанр</th><th>Родительский жанр</th><th>Фильмов</th><th class="actions">Действия</th></tr></thead>
            <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->parent?->name ?? '—' }}</td>
                    <td>{{ $category->films_count }}</td>
                    <td class="actions">
                        <a class="button secondary small" href="{{ route('admin.categories.edit', $category) }}">Изменить</a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Удалить жанр?')">
                            @csrf @method('DELETE')
                            <button class="button danger small" type="submit">Удалить</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="empty">Жанров пока нет.</td></tr>
            @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $categories->links() }}</div>
    </section>
@endsection
