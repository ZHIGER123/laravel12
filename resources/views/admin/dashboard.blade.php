@extends('admin.layout')

@section('title', 'Обзор')

@section('content')
    <h1>Hello Admin</h1>
    <p class="muted">Панель администратора: вы вошли как {{ auth('admin')->user()->email }}.</p>
    <section class="panel">
        <strong>Добро пожаловать!</strong>
        <span class="muted">Вход администратора настроен. Здесь можно разместить управление фильмами, категориями и отзывами.</span>
    </section>
@endsection
