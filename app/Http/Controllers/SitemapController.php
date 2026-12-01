<?php

namespace App\Http\Controllers;

use App\Enums\Locale;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\PricePlan;
use App\Models\Project;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\Response;

/**
 * XML-карта сайта для поисковиков.
 *
 * Каждая страница перечислена для каждого языка, и у каждой записи
 * указаны все языковые версии через xhtml:link hreflang — так Google
 * понимает, что /blog/x и /ru/blog/x — одна страница на разных языках,
 * а не дубли.
 */
class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        /** @var list<array{route: string, params: mixed, lastmod: ?string, priority: string}> $pages */
        $pages = [
            ['route' => 'home', 'params' => [], 'lastmod' => null, 'priority' => '1.0'],
            ['route' => 'services.index', 'params' => [], 'lastmod' => null, 'priority' => '0.9'],
            ['route' => 'prices.index', 'params' => [], 'lastmod' => null, 'priority' => '0.9'],
            ['route' => 'portfolio.index', 'params' => [], 'lastmod' => null, 'priority' => '0.7'],
            ['route' => 'blog.index', 'params' => [], 'lastmod' => null, 'priority' => '0.7'],
            ['route' => 'contacts', 'params' => [], 'lastmod' => null, 'priority' => '0.6'],
        ];

        foreach (ServiceCategory::query()->ordered()->get() as $category) {
            $pages[] = ['route' => 'services.category', 'params' => $category, 'lastmod' => $category->updated_at?->toAtomString(), 'priority' => '0.8'];
        }

        foreach (Service::query()->published()->get() as $service) {
            $pages[] = ['route' => 'services.show', 'params' => $service, 'lastmod' => $service->updated_at?->toAtomString(), 'priority' => '0.8'];
        }

        $priceCategories = PricePlan::query()->where('is_active', true)->distinct()->pluck('category');

        foreach (array_intersect(PricePlan::CATEGORIES, $priceCategories->all()) as $category) {
            $pages[] = ['route' => 'prices.category', 'params' => $category, 'lastmod' => null, 'priority' => '0.7'];
        }

        foreach (Project::CATEGORIES as $category) {
            $pages[] = ['route' => 'portfolio.category', 'params' => $category, 'lastmod' => null, 'priority' => '0.5'];
        }

        foreach (PostCategory::query()->ordered()->get() as $category) {
            $pages[] = ['route' => 'blog.category', 'params' => $category, 'lastmod' => null, 'priority' => '0.5'];
        }

        foreach (Post::query()->published()->get() as $post) {
            $pages[] = ['route' => 'blog.show', 'params' => $post, 'lastmod' => $post->updated_at?->toAtomString(), 'priority' => '0.6'];
        }

        return response()
            ->view('sitemap', ['pages' => $pages, 'locales' => Locale::cases()])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
