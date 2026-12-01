<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Project;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\View;

/**
 * Услуги: общий список, разделы (/services/website) и страница услуги
 * (/service/website-development). Адреса как на старом сайте.
 */
class ServiceController extends Controller
{
    /**
     * Какой чип «направления» в форме заявки выбрать заранее на странице
     * услуги из раздела. Для разделов без своего чипа (маркетинг, фото)
     * остаётся первый чип по умолчанию.
     *
     * @var array<string, string>
     */
    private const FORM_SERVICES = [
        'website' => 'Сайт жасау',
        'design' => 'Дизайн / Бренд',
        'server' => 'Сервер / Қауіпсіздік',
    ];

    public function index(): View
    {
        return view('services.index', [
            'categories' => $this->categories(),
            'current' => null,
            'services' => Service::query()->published()->with('category')->get(),
            ...$this->pageBlocks(),
        ]);
    }

    public function category(ServiceCategory $category): View
    {
        return view('services.index', [
            'categories' => $this->categories(),
            'current' => $category,
            'services' => $category->services()->published()->with('category')->get(),
            ...$this->pageBlocks(),
        ]);
    }

    /**
     * Скрытая в админке услуга — 404: так поисковик выкинет её из индекса.
     */
    public function show(Service $service): View
    {
        abort_unless($service->is_published, 404);

        $service->load('category');

        return view('services.show', [
            'service' => $service,
            'related' => Service::query()
                ->published()
                ->whereKeyNot($service->getKey())
                ->when(
                    $service->service_category_id,
                    fn (Builder $query, int $categoryId) => $query->where('service_category_id', $categoryId),
                )
                ->limit(6)
                ->get(),
            'services' => Lead::SERVICES,
            'budgets' => Lead::BUDGETS,
            'formService' => self::FORM_SERVICES[$service->category->slug ?? ''] ?? null,
        ]);
    }

    /**
     * Блоки под списком услуг: форма заявки и «Біздің клиенттер» (работы
     * с главной — те же, что в первом экране и в портфолио).
     *
     * @return array{formServices: array<string, string>, budgets: array<string, string>, clients: Collection<int, Project>}
     */
    private function pageBlocks(): array
    {
        return [
            'formServices' => Lead::SERVICES,
            'budgets' => Lead::BUDGETS,
            'clients' => Project::query()->published()->featured()->limit(4)->get(),
        ];
    }

    /**
     * Разделы для чипсов-фильтров: только те, где есть хоть одна услуга.
     *
     * @return Collection<int, ServiceCategory>
     */
    private function categories(): Collection
    {
        return ServiceCategory::query()
            ->ordered()
            ->whereHas('services', fn (Builder $query) => $query->where('is_published', true))
            ->get();
    }
}
