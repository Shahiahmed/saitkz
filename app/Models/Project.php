<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * Кейс портфолио. Класс назван Project, а не Case: case — зарезервированное
 * слово PHP.
 *
 * На главной показываются только is_featured — крупно, в рамке браузера.
 * Страница /portfolio показывает все работы с разбивкой по category
 * (website / design), как на старом сайте.
 *
 * @property array<string, string> $title
 * @property array<string, string>|null $tag
 * @property array<string, string>|null $description
 * @property array<string, string>|null $image_alt
 */
#[Fillable([
    'title', 'tag', 'description', 'category', 'url', 'address_label',
    'image', 'image_alt', 'image_centered', 'sort', 'is_featured', 'is_published',
])]
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    use HasTranslations;

    /** Разделы страницы /portfolio — адреса как на старом сайте. */
    public const CATEGORIES = ['website', 'design'];

    /** @var list<string> */
    protected array $translatable = ['title', 'tag', 'description', 'image_alt'];

    protected function casts(): array
    {
        return [
            'image_centered' => 'boolean',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true)->orderBy('sort');
    }

    #[Scope]
    protected function featured(Builder $query): void
    {
        $query->where('is_featured', true);
    }

    /** Домен без протокола и слэша — для подписи ссылки. */
    public function host(): ?string
    {
        if (! $this->url) {
            return null;
        }

        return preg_replace('~^www\.~', '', parse_url($this->url, PHP_URL_HOST) ?: $this->url);
    }

    public function imageUrl(): string
    {
        return Storage::disk('public')->url($this->image);
    }
}
