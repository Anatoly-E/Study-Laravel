@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
<h2>Регистрация</h2>

<form method="POST" action="/register">
    @if ($errors->any())
        <div style="color:red; margin-bottom:15px;">
            {{ $errors->first() }}
        </div>
    @endif

    @csrf
    <input type="text" name="name" placeholder="Имя"><br><br>
    <input type="email" name="email" placeholder="Email"><br><br>
    <input type="password" name="password" placeholder="Пароль"><br><br>
    <input type="password" name="password_confirmation" placeholder="Повтор пароля"><br><br>

    <button>Зарегистрироваться</button>
</form>
@endsection
