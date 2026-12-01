<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\PricePlan;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\View;

/**
 * Страница «Бағалар»: /prices — все пакеты, /prices/seo — один раздел.
 *
 * Разделы — отдельные адреса, а не JS-вкладки, как в портфолио и блоге:
 * у «SEO бағасы» свой заголовок и своё место в поиске.
 */
class PriceController extends Controller
{
    public function __invoke(?string $category = null): View
    {
        /** @var Collection<int, PricePlan> $plans */
        $plans = PricePlan::query()->active()->get();

        // Порядок разделов — как в PricePlan::CATEGORIES; пустые не выводим.
        $byCategory = collect(PricePlan::CATEGORIES)
            ->mapWithKeys(fn (string $key) => [$key => $plans->where('category', $key)->values()])
            ->filter(fn ($items) => $items->isNotEmpty());

        abort_if($category !== null && ! $byCategory->has($category), 404);

        return view('prices', [
            'current' => $category,
            'byCategory' => $byCategory,
            'plans' => $category ? $byCategory[$category] : $byCategory->flatten(1),
            'services' => Lead::SERVICES,
            'budgets' => Lead::BUDGETS,
        ]);
    }
}
