<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Database\Factories\ServiceCategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\RouteKey;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Раздел услуг: Сайт, Дизайн, Сервер, Маркетинг, Фото-Видео, Мобильді
 * қондырма. Страница раздела — /services/{slug}.
 *
 * @property array<string, string> $name
 * @property array<string, string>|null $description
 */
#[Fillable(['slug', 'name', 'description', 'sort'])]
#[RouteKey('slug')]
class ServiceCategory extends Model
{
    /** @use HasFactory<ServiceCategoryFactory> */
    use HasFactory;

    use HasTranslations;

    /** @var list<string> */
    protected array $translatable = ['name', 'description'];

    #[Scope]
    protected function ordered(Builder $query): void
    {
        $query->orderBy('sort')->orderBy('id');
    }

    /**
     * @return HasMany<Service, $this>
     */
    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }
}
