<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Database\Factories\ServiceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\RouteKey;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * Услуга — отдельная страница /service/{slug}. Адреса перенесены со
 * старого сайта один в один: эти страницы уже в индексе поисковиков.
 *
 * @property array<string, string> $name
 * @property array<string, string>|null $description
 * @property array<string, string>|null $body
 */
#[Fillable([
    'service_category_id', 'slug', 'name', 'description', 'body',
    'image', 'thumb', 'sort', 'is_published',
])]
#[RouteKey('slug')]
class Service extends Model
{
    /** @use HasFactory<ServiceFactory> */
    use HasFactory;

    use HasTranslations;

    /** @var list<string> */
    protected array $translatable = ['name', 'description', 'body'];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true)->orderBy('sort')->orderBy('id');
    }

    /**
     * @return BelongsTo<ServiceCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    public function imageUrl(): ?string
    {
        return $this->image ? Storage::disk('public')->url($this->image) : null;
    }

    /** Картинка для карточки: маленькая, а если её нет — большая. */
    public function thumbUrl(): ?string
    {
        $path = $this->thumb ?: $this->image;

        return $path ? Storage::disk('public')->url($path) : null;
    }
}
