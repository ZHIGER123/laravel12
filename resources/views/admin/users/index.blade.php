@extends('admin.layout')

@section('title', 'Пользователи')

@section('content')
    <div class="page-heading">
        <div><h1>Пользователи</h1><p class="muted">Список активных и удалённых аккаунтов.</p></div>
    </div>
    @if (session('status')) <div class="notice success">{{ session('status') }}</div> @endif
    <section class="panel table-wrap">
        <table>
            <thead><tr><th>ФИО</th><th>Email</th><th>Пол</th><th>Дата рождения</th><th>Статус</th><th>Действия</th></tr></thead>
            <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $user->fio }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->gender?->name ?? '—' }}</td>
                    <td>{{ $user->birthday?->format('d.m.Y') ?? '—' }}</td>
                    <td>{{ $user->trashed() ? 'Удалён' : 'Активен' }}</td>
                    <td class="actions">
                        @if ($user->trashed())
                            <form method="POST" action="{{ route('admin.users.restore', $user->id) }}">
                                @csrf @method('PATCH')
                                <button class="button small" type="submit">Восстановить</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Удалить пользователя?')">
                                @csrf @method('DELETE')
                                <button class="button danger small" type="submit">Удалить</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty">Пользователей пока нет.</td></tr>
            @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $users->links() }}</div>
    </section>
@endsection
