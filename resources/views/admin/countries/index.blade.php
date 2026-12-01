@extends('admin.layout')

@section('title', 'Страны')

@section('content')
    <div class="page-heading">
        <div><h1>Страны</h1><p class="muted">Справочник стран производства.</p></div>
        <a class="button" href="{{ route('admin.countries.create') }}">Добавить страну</a>
    </div>
    @if (session('status')) <div class="notice success">{{ session('status') }}</div> @endif
    @if ($errors->has('country')) <div class="notice error">{{ $errors->first('country') }}</div> @endif
    <section class="panel table-wrap">
        <table>
            <thead><tr><th>Страна</th><th>Фильмов</th><th class="actions">Действия</th></tr></thead>
            <tbody>
            @forelse ($countries as $country)
                <tr>
                    <td>{{ $country->name }}</td>
                    <td>{{ $country->films_count }}</td>
                    <td class="actions">
                        <a class="button secondary small" href="{{ route('admin.countries.edit', $country) }}">Изменить</a>
                        <form method="POST" action="{{ route('admin.countries.destroy', $country) }}" onsubmit="return confirm('Удалить страну?')">
                            @csrf @method('DELETE')
                            <button class="button danger small" type="submit">Удалить</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="empty">Стран пока нет.</td></tr>
            @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $countries->links() }}</div>
    </section>
@endsection
