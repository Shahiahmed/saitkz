<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        return view('blog.index', [
            'posts' => Post::query()->published()->paginate(12),
        ]);
    }

    /**
     * Черновики и статьи с будущей датой отдаём как 404 — для посетителя
     * их ещё не существует. Ссылку для проверки даёт кнопка в админке
     * только у опубликованных.
     */
    public function show(Post $post): View
    {
        abort_unless($post->isVisible(), 404);

        return view('blog.show', [
            'post' => $post,
            'more' => Post::query()->published()->whereKeyNot($post->getKey())->limit(3)->get(['id', 'title', 'slug', 'published_at']),
        ]);
    }
}
