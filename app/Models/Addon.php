<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Database\Factories\AddonFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Дополнительная функция калькулятора (шаг 2): SEO, онлайн-оплата и т.п.
 *
 * @property array<string, string> $name
 * @property array<string, string>|null $hint
 */
#[Fillable(['name', 'hint', 'price', 'days', 'sort', 'is_active'])]
class Addon extends Model
{
    /** @use HasFactory<AddonFactory> */
    use HasFactory;

    use HasTranslations;

    /** @var list<string> */
    protected array $translatable = ['name', 'hint'];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'days' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('is_active', true)->orderBy('sort');
    }
}
