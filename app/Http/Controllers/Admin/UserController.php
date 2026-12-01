<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::withTrashed()
            ->with('gender')
            ->orderByRaw('CASE WHEN deleted_at IS NULL THEN 0 ELSE 1 END')
            ->orderBy('fio')
            ->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    public function destroy(User $user): RedirectResponse
    {
        $user->delete();

        return to_route('admin.users.index')->with('status', 'Пользователь удалён.');
    }

    public function restore(string $user): RedirectResponse
    {
        User::withTrashed()->findOrFail($user)->restore();

        return to_route('admin.users.index')->with('status', 'Пользователь восстановлен.');
    }
}
