<?php

namespace App\Models;

use App\Enums\LeadStatus;
use Database\Factories\LeadFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Заявка из формы на сайте.
 *
 * estimate — снимок расчёта калькулятора на момент заявки. Храним копию,
 * а не ссылки на тарифы: цены в админке поменяются, а в старой заявке
 * должна остаться та сумма, которую клиент видел.
 *
 * @property array{
 *     site_type: array{id: int, name: string, price: int, days: int},
 *     addons: list<array{id: int, name: string, price: int, days: int}>,
 *     express: bool,
 *     total: int,
 *     days: int
 * }|null $estimate
 */
#[Fillable([
    'service', 'budget', 'name', 'phone', 'email', 'task',
    'estimate', 'status', 'note', 'locale', 'page', 'ip', 'user_agent',
])]
class Lead extends Model
{
    /** @use HasFactory<LeadFactory> */
    use HasFactory;

    /**
     * Чипсы формы: значение (оно и уходит в базу) => подпись на кнопке.
     * Один список и для разметки, и для валидации.
     *
     * @var array<string, string>
     */
    public const SERVICES = [
        'Сайт жасау' => 'Сайт жасау',
        'Интернет-дүкен' => 'Интернет-дүкен',
        'Редизайн' => 'Редизайн',
        'Дизайн / Бренд' => 'Дизайн / Бренд',
        'Сервер / Қауіпсіздік' => 'Сервер',
        'SEO жылжыту' => 'SEO жылжыту',
    ];

    /** @var array<string, string> */
    public const BUDGETS = [
        '150 000 — 300 000 ₸' => '150k — 300k ₸',
        '300 000 — 600 000 ₸' => '300k — 600k ₸',
        '600 000 ₸ бастап' => '600k+ ₸',
        'Талқылау барысында' => 'Әлі нақтыланбаған',
    ];

    protected $attributes = [
        'status' => 'new',
    ];

    protected function casts(): array
    {
        return [
            'estimate' => 'array',
            'status' => LeadStatus::class,
        ];
    }

    /**
     * Строки расчёта для карточки заявки в админке.
     *
     * @return list<string>
     */
    public function estimateLines(): array
    {
        if (! $this->estimate) {
            return [];
        }

        $lines = [sprintf(
            '%s — %s, %d дн.',
            $this->estimate['site_type']['name'],
            self::money($this->estimate['site_type']['price']),
            $this->estimate['site_type']['days'],
        )];

        foreach ($this->estimate['addons'] as $addon) {
            $lines[] = sprintf('+ %s — %s', $addon['name'], self::money($addon['price']));
        }

        if ($this->estimate['express']) {
            $lines[] = 'Срочно: ×1.3 к цене, срок ×0.6';
        }

        return $lines;
    }

    public function estimateTotalLabel(): string
    {
        if (! $this->estimate) {
            return '—';
        }

        return self::money($this->estimate['total']).' · ~'.$this->estimate['days'].' дн.';
    }

    public static function money(int $amount): string
    {
        return number_format($amount, 0, '', ' ').' ₸';
    }
}
