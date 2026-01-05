@extends('layouts.app')

@section('title', 'Вход')

@section('content')
<h2>Вход</h2>

<form method="POST" action="/login">
    
    @if ($errors->any())
        <div style="color:red; margin-bottom:15px;">
            {{ $errors->first() }}
        </div>
    @endif

    @csrf
    <input type="email" name="email" placeholder="Email"><br><br>
    <input type="password" name="password" placeholder="Пароль"><br><br>

    <button>Войти</button>
</form>
@endsection
