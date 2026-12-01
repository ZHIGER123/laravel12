@extends('admin.layout')

@section('title', $film ? 'Оценки: '.$film->name : 'Оценки')

@section('content')
    <div class="page-heading">
        <div>
            <h1>{{ $film ? 'Оценки фильма' : 'Оценки' }}</h1>
            @if ($film) <p class="muted">Фильм: {{ $film->name }}</p> @else <p class="muted">Оценки пользователей ко всем фильмам.</p> @endif
        </div>
        @if ($film) <a class="button secondary" href="{{ route('admin.ratings.index') }}">Все оценки</a> @endif
    </div>
    @if (session('status')) <div class="notice success">{{ session('status') }}</div> @endif
    <section class="panel table-wrap">
        <table>
            <thead><tr><th>Фильм</th><th>Пользователь</th><th>Оценка</th><th>Дата</th><th>Действия</th></tr></thead>
            <tbody>
            @forelse ($ratings as $rating)
                <tr>
                    <td>{{ $rating->film?->name ?? 'Фильм удалён' }}</td>
                    <td>{{ $rating->user?->fio ?? 'Пользователь удалён' }}</td>
                    <td>{{ $rating->ball }}</td>
                    <td>{{ $rating->created_at?->format('d.m.Y H:i') }}</td>
                    <td class="actions">
                        <form method="POST" action="{{ route('admin.ratings.destroy', $rating) }}" onsubmit="return confirm('Удалить оценку?')">
                            @csrf @method('DELETE')
                            <button class="button danger small" type="submit">Удалить</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty">Оценки не найдены.</td></tr>
            @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $ratings->links() }}</div>
    </section>
@endsection
