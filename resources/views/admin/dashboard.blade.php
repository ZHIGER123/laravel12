@extends('admin.layout')

@section('title', 'Обзор')

@section('content')
    <h1>Hello Admin</h1>
    <p class="muted">Панель администратора: вы вошли как {{ auth('admin')->user()->email }}.</p>
    <section class="panel">
        <strong>Добро пожаловать!</strong>
        <span class="muted">Выберите раздел в меню, чтобы управлять странами, жанрами, фильмами, пользователями, отзывами и оценками.</span>
    </section>
@endsection
