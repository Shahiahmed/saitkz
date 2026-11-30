<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\View;

/**
 * Блог: список (/blogs), рубрика (/blogs/codes) и статья (/blog/slug).
 */
class PostController extends Controller
{
    public function index(): View
    {
        return view('blog.index', [
            'categories' => $this->categories(),
            'current' => null,
            'posts' => Post::query()->published()->with('category')->paginate(12),
        ]);
    }

    public function category(PostCategory $category): View
    {
        return view('blog.index', [
            'categories' => $this->categories(),
            'current' => $category,
            'posts' => $category->posts()->published()->with('category')->paginate(12),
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

        $post->load('category');

        return view('blog.show', [
            'post' => $post,
            'more' => Post::query()->published()->whereKeyNot($post->getKey())->limit(3)->get(['id', 'title', 'slug', 'published_at']),
        ]);
    }

    /**
     * Рубрики для чипсов-фильтров: только те, где есть опубликованные статьи.
     *
     * @return Collection<int, PostCategory>
     */
    private function categories(): Collection
    {
        return PostCategory::query()->ordered()->whereHas('posts', fn ($query) => $query->published())->get();
    }
}
