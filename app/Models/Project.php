<?php

namespace App\Models;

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
 */
#[Fillable([
    'title', 'tag', 'description', 'url', 'address_label',
    'image', 'image_alt', 'image_centered', 'sort', 'is_published',
])]
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'image_centered' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true)->orderBy('sort');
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
