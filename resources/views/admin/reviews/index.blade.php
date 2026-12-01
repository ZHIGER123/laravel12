@extends('admin.layout')

@section('title', $film ? 'Отзывы: '.$film->name : 'Отзывы')

@section('content')
    <div class="page-heading">
        <div>
            <h1>{{ $film ? 'Отзывы к фильму' : 'Отзывы' }}</h1>
            @if ($film) <p class="muted">Фильм: {{ $film->name }}</p> @else <p class="muted">Отзывы пользователей ко всем фильмам.</p> @endif
        </div>
        @if ($film) <a class="button secondary" href="{{ route('admin.reviews.index') }}">Все отзывы</a> @endif
    </div>
    @if (session('status')) <div class="notice success">{{ session('status') }}</div> @endif
    <section class="panel table-wrap">
        <table>
            <thead><tr><th>Фильм</th><th>Пользователь</th><th>Отзыв</th><th>Дата</th><th>Статус</th><th>Действия</th></tr></thead>
            <tbody>
            @forelse ($reviews as $review)
                <tr>
                    <td>{{ $review->film?->name ?? 'Фильм удалён' }}</td>
                    <td>{{ $review->user?->fio ?? 'Пользователь удалён' }}</td>
                    <td>{{ $review->message }}</td>
                    <td>{{ $review->created_at?->format('d.m.Y H:i') }}</td>
                    <td>{{ $review->is_approved ? 'Одобрен' : 'Ожидает одобрения' }}</td>
                    <td class="actions">
                        @unless ($review->is_approved)
                            <form method="POST" action="{{ route('admin.reviews.approved', $review) }}">
                                @csrf @method('PATCH')
                                <button class="button small" type="submit">Одобрить</button>
                            </form>
                        @endunless
                        <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" onsubmit="return confirm('Удалить отзыв?')">
                            @csrf @method('DELETE')
                            <button class="button danger small" type="submit">Удалить</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty">Отзывы не найдены.</td></tr>
            @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $reviews->links() }}</div>
    </section>
@endsection
