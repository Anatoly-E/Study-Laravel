@extends('layouts.app')

@section('title', 'Все статьи')

@section('content')
<div class="container">
    <h1 class="mb-4">Все статьи</h1>
    
    @auth
        <a href="{{ route('posts.create') }}" class="btn btn-success mb-3">
            Создать статью
        </a>
        <a href="{{ route('posts.my-posts') }}" class="btn btn-primary mb-3">
            Мои статьи
        </a>
    @endauth
    
    @if($posts->count() > 0)
        <div class="row">
            @foreach($posts as $post)
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">{{ $post->title }}</h5>
                            <p class="card-text">{{ Str::limit($post->content, 150) }}</p>
                            <p class="text-muted">
                                Автор: {{ $post->user->name }} | 
                                {{ $post->created_at->format('d.m.Y') }} |
                                Просмотров: {{ $post->views }}
                            </p>
                        </div>
                        <div class="card-footer">
                            <a href="{{ route('posts.show', $post) }}" class="btn btn-primary">
                                Читать
                            </a>
                            @auth
                                @if($post->isAuthor(Auth::user()))
                                    <a href="{{ route('posts.edit', $post) }}" class="btn btn-warning">
                                        Редактировать
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="d-flex justify-content-center">
            {{ $posts->links() }}
        </div>
    @else
        <div class="alert alert-info">
            Статьи не найдены. Будьте первым, кто создаст статью!
        </div>
    @endif
</div>
@endsection