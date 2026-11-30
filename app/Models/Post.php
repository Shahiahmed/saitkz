<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\RouteKey;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * Статья блога. Адрес — /blog/{slug}; slug один для всех языков, меняется
 * только префикс (/ru/blog/..., /en/blog/...).
 *
 * @property array<string, string> $title
 * @property array<string, string>|null $excerpt
 * @property array<string, string>|null $body
 */
#[Fillable(['post_category_id', 'title', 'slug', 'excerpt', 'body', 'cover', 'published_at', 'is_published'])]
#[RouteKey('slug')]
class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory;

    use HasTranslations;

    /** @var list<string> */
    protected array $translatable = ['title', 'excerpt', 'body'];

    protected function casts(): array
    {
        return [
            'published_at' => 'date',
            'is_published' => 'boolean',
        ];
    }

    /**
     * Опубликованные — это включённые и с датой не в будущем: так статью
     * можно подготовить заранее и поставить на нужный день.
     */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true)
            ->whereNotNull('published_at')
            ->whereDate('published_at', '<=', now())
            ->orderByDesc('published_at');
    }

    /**
     * @return BelongsTo<PostCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(PostCategory::class, 'post_category_id');
    }

    public function isVisible(): bool
    {
        return $this->is_published
            && $this->published_at !== null
            && $this->published_at->lte(now());
    }

    public function coverUrl(): ?string
    {
        return $this->cover ? Storage::disk('public')->url($this->cover) : null;
    }
}
