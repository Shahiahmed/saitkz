<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

/**
 * Портфолио: все работы (/portfolio) и разделы «Сайттар» (/portfolio/website)
 * и «Дизайн» (/portfolio/design). Какие разделы бывают — Project::CATEGORIES,
 * чужие значения отсекает ещё маршрут (whereIn).
 */
class PortfolioController extends Controller
{
    public function index(?string $category = null): View
    {
        return view('portfolio.index', [
            'current' => $category,
            'projects' => Project::query()
                ->published()
                ->when($category, fn (Builder $query, string $category) => $query->where('category', $category))
                ->reorder()
                ->orderByDesc('is_featured')
                ->orderBy('sort')
                ->orderBy('id')
                ->get(),
        ]);
    }
}
