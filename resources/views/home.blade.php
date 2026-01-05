@extends('layouts.app')

@section('title', 'Главная')

@section('content')
<h1>Учебный проект Laravel</h1>

<p>
    Это простой проект с авторизацией, регистрацией и кешированием.
</p>

@auth
    <p>Вы авторизованы как <b>{{ auth()->user()->name }}</b></p>
    <a href="/dashboard">Перейти в профиль</a>
@else
    <p>Войдите или зарегистрируйтесь для доступа к профилю.</p>
@endauth
@endsection
