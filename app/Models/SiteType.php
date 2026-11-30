<?php

namespace App\Models;

use Database\Factories\SiteTypeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Тип сайта: плитка в «Бағалар» и одновременно первый шаг калькулятора.
 */
#[Fillable(['name', 'description', 'price', 'days', 'sort', 'is_active'])]
class SiteType extends Model
{
    /** @use HasFactory<SiteTypeFactory> */
    use HasFactory;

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
