<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    // Показать список всех статей
    public function index()
    {
        $posts = Post::where('is_published', true)
                    ->orderBy('created_at', 'desc')
                    ->paginate(10);
        
        return view('posts.index', compact('posts'));
    }
    // Показать форму создания статьи
    public function create()
    {
        return view('posts.create');
    }
    // Сохранить новую статью
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
        ]);

        $post = new Post();
        $post->title = $validated['title'];
        $post->slug = Post::generateSlug($validated['title']);
        $post->content = $validated['content'];
        $post->user_id = Auth::id();
        $post->save();

        return redirect()->route('posts.show', $post)
                         ->with('success', 'Статья успешно создана!');
    }
    // Показать одну статью
    public function show(Post $post)
    {
        // Увеличиваем счетчик просмотров
        $post->increment('views');
        
        return view('posts.show', compact('post'));
    }
    // Показать форму редактирования статьи
    public function edit(Post $post)
    {
        // Проверяем, что пользователь - автор статьи
        if (!$post->isAuthor(Auth::user())) {
            abort(403, 'Вы не можете редактировать эту статью');
        }

        return view('posts.edit', compact('post'));
    }
    // Обновить статью
    public function update(Request $request, Post $post)
    {
        // Проверяем, что пользователь - автор статьи
        if (!$post->isAuthor(Auth::user())) {
            abort(403, 'Вы не можете редактировать эту статью');
        }

        $validated = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
        ]);

        $post->title = $validated['title'];
        $post->content = $validated['content'];
        $post->save();

        return redirect()->route('posts.show', $post)
                         ->with('success', 'Статья успешно обновлена!');
    }
    // Удалить статью
    public function destroy(Post $post)
    {
        // Проверяем, что пользователь - автор статьи
        if (!$post->isAuthor(Auth::user())) {
            abort(403, 'Вы не можете удалить эту статью');
        }

        $post->delete();

        return redirect()->route('posts.index')
                         ->with('success', 'Статья успешно удалена!');
    }
    // Мои статьи 
    public function myPosts()
    {
        $posts = Auth::user()->posts()
                    ->orderBy('created_at', 'desc')
                    ->paginate(10);
        
        return view('posts.my-posts', compact('posts'));
    }
}