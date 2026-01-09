@extends('layouts.app')

@section('title', 'Профиль')

@section('content')
<div class="container">
    <h1>Панель управления</h1>
    <p>Добро пожаловать, {{ $user->name}}!</p>
    
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Статьи</h5>
                    <p class="card-text">Управление вашими статьями</p>
                    <a href="{{ route('posts.my-posts') }}" class="btn btn-primary">Мои статьи</a>
                    <a href="{{ route('posts.create') }}" class="btn btn-success">Создать статью</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Все статьи</h5>
                    <p class="card-text">Просмотр всех статей</p>
                    <a href="{{ route('posts.index') }}" class="btn btn-primary">Смотреть все</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection