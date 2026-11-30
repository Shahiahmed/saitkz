<?php

namespace App\Http\Controllers;

use App\Models\Addon;
use App\Models\Lead;
use App\Models\Post;
use App\Models\Project;
use App\Models\Review;
use App\Models\SiteType;
use Illuminate\View\View;

/**
 * Главная. Всё, что редактируется в админке (цены, кейсы, отзывы,
 * блог), берётся из базы; остальной текст живёт прямо в шаблонах.
 */
class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'siteTypes' => SiteType::query()->active()->get(),
            'addons' => Addon::query()->active()->get(),
            'projects' => Project::query()->published()->featured()->get(),
            'reviews' => Review::query()->published()->get(),
            'posts' => Post::query()->published()->limit(4)->get(['id', 'title', 'slug', 'published_at']),
            'services' => Lead::SERVICES,
            'budgets' => Lead::BUDGETS,
        ]);
    }
}
