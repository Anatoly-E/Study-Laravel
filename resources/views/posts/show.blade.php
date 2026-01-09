@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="container">
    <article>
        <h1>{{ $post->title }}</h1>
        
        <div class="text-muted mb-3">
            Автор: {{ $post->user->name }} | 
            Опубликовано: {{ $post->created_at->format('d.m.Y H:i') }} | 
            Просмотров: {{ $post->views }}
        </div>
        
        <div class="mb-4">
            {!! nl2br(e($post->content)) !!}
        </div>
        
        <div class="mt-4">
            @auth
                @if($post->isAuthor(Auth::user()))
                    <a href="{{ route('posts.edit', $post) }}" class="btn btn-warning">Редактировать</a>
                    
                    <form action="{{ route('posts.destroy', $post) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" 
                                onclick="return confirm('Удалить статью?')">Удалить</button>
                    </form>
                @endif
            @endauth
            
            <a href="{{ route('posts.index') }}" class="btn btn-secondary">Назад к списку</a>
        </div>
    </article>
</div>
@endsection