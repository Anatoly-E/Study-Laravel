@extends('layouts.app')

@section('title', 'Мои статьи')

@section('content')
<div class="container">
    <h1 class="mb-4">Мои статьи</h1>
    
    <a href="{{ route('posts.create') }}" class="btn btn-success mb-3">Создать статью</a>
    <a href="{{ route('posts.index') }}" class="btn btn-primary mb-3">Все статьи</a>
    
    @if($posts->count() > 0)
        <div class="row">
            @foreach($posts as $post)
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">{{ $post->title }}</h5>
                            <p class="card-text">{{ Str::limit($post->content, 150) }}</p>
                            <p class="text-muted">
                                Статус: {{ $post->is_published ? 'Опубликовано' : 'Черновик' }} | 
                                {{ $post->created_at->format('d.m.Y') }} |
                                Просмотров: {{ $post->views }}
                            </p>
                        </div>
                        <div class="card-footer">
                            <a href="{{ route('posts.show', $post) }}" class="btn btn-primary">Читать</a>
                            <a href="{{ route('posts.edit', $post) }}" class="btn btn-warning">Редактировать</a>
                            
                            <form action="{{ route('posts.destroy', $post) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" 
                                        onclick="return confirm('Удалить статью?')">Удалить</button>
                            </form>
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
            У вас пока нет статей. <a href="{{ route('posts.create') }}">Создайте первую!</a>
        </div>
    @endif
</div>
@endsection