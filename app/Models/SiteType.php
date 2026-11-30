<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Database\Factories\SiteTypeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Тип сайта: плитка в «Бағалар» и одновременно первый шаг калькулятора.
 *
 * @property array<string, string> $name
 * @property array<string, string> $description
 */
#[Fillable(['name', 'description', 'price', 'days', 'sort', 'is_active'])]
class SiteType extends Model
{
    /** @use HasFactory<SiteTypeFactory> */
    use HasFactory;

    use HasTranslations;

    /** @var list<string> */
    protected array $translatable = ['name', 'description'];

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
        $query->where('is_active', true)->orderBy('sort')->orderBy('price');
    }
}
