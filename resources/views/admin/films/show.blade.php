@extends('admin.layout')

@section('title', $film->name)

@section('content')
    <div class="page-heading">
        <div>
            <h1>{{ $film->name }}</h1>
            <p class="muted">Карточка фильма — сведения, отзывы и оценки зрителей.</p>
        </div>
        <div class="actions">
            <a class="button secondary" href="{{ route('admin.films.index') }}">← К списку</a>
            <a class="button" href="{{ route('admin.films.edit', $film) }}">Изменить фильм</a>
        </div>
    </div>

    <section class="panel detail-panel">
        <div class="film-overview">
            <div>
                @if ($film->link_img)
                    <img class="film-poster" src="{{ $film->link_img }}" alt="Постер фильма «{{ $film->name }}»">
                @else
                    <div class="film-poster-placeholder">Постер не добавлен</div>
                @endif
            </div>
            <div>
                <dl class="film-facts">
                    <div><dt>ID фильма</dt><dd>{{ $film->id }}</dd></div>
                    <div><dt>Страна</dt><dd>{{ $film->country->name }}</dd></div>
                    <div><dt>Год выпуска</dt><dd>{{ $film->year_of_issue }}</dd></div>
                    <div><dt>Продолжительность</dt><dd>{{ $film->duration }} мин.</dd></div>
                    <div><dt>Возрастное ограничение</dt><dd>{{ $film->age }}+</dd></div>
                    <div><dt>Добавлен в каталог</dt><dd>{{ $film->created_at?->format('d.m.Y H:i') ?? '—' }}</dd></div>
                    <div><dt>Средняя оценка</dt><dd>{{ $ratingAverage !== null ? number_format((float) $ratingAverage, 1).' / 5' : 'Пока нет оценок' }}</dd></div>
                    <div><dt>Отзывы</dt><dd>{{ $reviewCount }} активных, {{ $approvedReviewCount }} одобрено</dd></div>
                    <div><dt>Оценки</dt><dd>{{ $film->ratings->count() }}</dd></div>
                </dl>

                <div class="genre-list" aria-label="Жанры фильма">
                    @forelse ($film->categories as $category)
                        <span class="genre-chip">{{ $category->name }}</span>
                    @empty
                        <span class="muted">Жанры не указаны</span>
                    @endforelse
                </div>

                <div class="detail-links">
                    @if ($film->link_kinopoisk)
                        <a class="button secondary" href="{{ $film->link_kinopoisk }}" target="_blank" rel="noopener noreferrer">Страница на Кинопоиске ↗</a>
                    @endif
                    <a class="button secondary" href="{{ $film->link_video }}" target="_blank" rel="noopener noreferrer">Смотреть / трейлер ↗</a>
                    <a class="button secondary" href="{{ route('admin.films.categories.index', $film) }}">Управлять жанрами</a>
                </div>
            </div>
        </div>
    </section>

    <section class="detail-section">
        <h2>Отзывы ({{ $film->reviews->count() }})</h2>
        <div class="panel table-wrap">
            <table>
                <thead><tr><th>Пользователь</th><th>Отзыв</th><th>Дата</th><th>Статус</th></tr></thead>
                <tbody>
                @forelse ($film->reviews as $review)
                    <tr>
                        <td>{{ $review->user?->fio ?? 'Пользователь удалён' }}</td>
                        <td>{{ $review->message }}</td>
                        <td>{{ $review->created_at?->format('d.m.Y H:i') ?? '—' }}</td>
                        <td>
                            @if ($review->trashed())
                                <span class="status-badge deleted">Удалён</span>
                            @elseif ($review->is_approved)
                                <span class="status-badge">Одобрен</span>
                            @else
                                <span class="status-badge pending">Ожидает одобрения</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty">Пока нет отзывов к этому фильму.</td></tr>
                @endforelse
                </tbody>
            </table>
            <div class="pagination">
                <a class="button secondary small" href="{{ route('admin.films.reviews.index', $film) }}">Открыть управление отзывами</a>
            </div>
        </div>
    </section>

    <section class="detail-section">
        <h2>Оценки ({{ $film->ratings->count() }})</h2>
        <div class="panel table-wrap">
            <table>
                <thead><tr><th>Пользователь</th><th>Оценка</th><th>Дата</th></tr></thead>
                <tbody>
                @forelse ($film->ratings as $rating)
                    <tr>
                        <td>{{ $rating->user?->fio ?? 'Пользователь удалён' }}</td>
                        <td><span class="rating-stars" aria-label="{{ $rating->ball }} из 5">{{ str_repeat('★', $rating->ball) }}{{ str_repeat('☆', max(0, 5 - $rating->ball)) }}</span> {{ $rating->ball }} / 5</td>
                        <td>{{ $rating->created_at?->format('d.m.Y H:i') ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="empty">Пока нет оценок к этому фильму.</td></tr>
                @endforelse
                </tbody>
            </table>
            <div class="pagination">
                <a class="button secondary small" href="{{ route('admin.films.ratings.index', $film) }}">Открыть управление оценками</a>
            </div>
        </div>
    </section>
@endsection