<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Database\Factories\PricePlanFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Пакет услуги на странице «Бағалар» (/prices): название, цена «от»,
 * периодичность оплаты, срок и состав пакета списком.
 *
 * Это не то же самое, что SiteType: типы сайтов — шаги калькулятора на
 * главной, а пакеты — витрина всех услуг агентства (сайты, поддержка,
 * SEO, реклама, SMM, дизайн). Цены сайтов в сидере взяты те же, что в
 * калькуляторе; при изменении цены её правят в обоих разделах админки.
 *
 * @property array<string, string> $name
 * @property array<string, string>|null $term
 * @property array<string, string>|null $features
 */
#[Fillable(['category', 'name', 'term', 'features', 'price', 'period', 'is_popular', 'sort', 'is_active'])]
class PricePlan extends Model
{
    /** @use HasFactory<PricePlanFactory> */
    use HasFactory;

    use HasTranslations;

    /**
     * Разделы прайса в порядке вывода. Подписи — site.prices.categories.*,
     * адрес раздела — /prices/{ключ}.
     */
    public const CATEGORIES = ['website', 'support', 'seo', 'ads', 'smm', 'design'];

    /**
     * Периодичность оплаты. Подпись после цены — site.prices.periods.*.
     */
    public const PERIODS = ['once', 'month', 'year'];

    /** @var list<string> */
    protected array $translatable = ['name', 'term', 'features'];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'is_popular' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('is_active', true)->orderBy('sort')->orderBy('price');
    }

    /**
     * Пункты состава пакета на текущем языке: в админке это textarea,
     * по пункту на строку. Пустые строки отбрасываем.
     *
     * @return list<string>
     */
    public function featureList(): array
    {
        return array_values(array_filter(
            array_map('trim', preg_split('/\R/u', $this->t('features')) ?: []),
            fn (string $line): bool => $line !== '',
        ));
    }
}
