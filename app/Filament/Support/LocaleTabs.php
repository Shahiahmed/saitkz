<?php

namespace App\Filament\Support;

use App\Enums\Locale;
use Closure;
use Filament\Forms\Components\Field;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Вкладки языков для переводимых полей в формах админки.
 *
 * Переводимое поле хранится JSON-ом {kk, ru, en, zh} (см. HasTranslations),
 * а в форме это отдельные инпуты title.kk, title.ru и т.д. — Filament сам
 * раскладывает их по ключам массива. Чтобы форма не превращалась в
 * простыню из 4×N полей, каждому языку — своя вкладка.
 *
 * Обязателен только казахский: если перевода нет, сайт покажет казахский
 * текст, так что пустые ru/en/zh страницу не ломают.
 *
 * Пример:
 *   LocaleTabs::make(fn (string $locale, bool $isDefault): array => [
 *       TextInput::make("title.{$locale}")->label('Название')->required($isDefault),
 *   ])
 */
final class LocaleTabs
{
    /**
     * @param  Closure(string $locale, bool $isDefault): array<int, Component|Field>  $fields
     */
    public static function make(Closure $fields): Tabs
    {
        $tabs = array_map(
            fn (Locale $locale): Tab => Tab::make($locale->label())
                ->schema($fields($locale->value, $locale === Locale::Default)),
            Locale::cases(),
        );

        return Tabs::make('Языки')
            ->tabs($tabs)
            ->columnSpanFull();
    }

    /**
     * Поиск в таблице по переводимому (JSON) полю — сразу по всем языкам.
     *
     * JSON-колонка в MySQL/MariaDB сравнивается бинарно (с учётом регистра),
     * поэтому приводим к нижнему регистру обе стороны. Юникод в JSON не
     * экранирован (см. HasTranslations::asJson), так что кириллица ищется.
     *
     * @return Closure(Builder<Model>, string): Builder<Model>
     */
    public static function search(string $column): Closure
    {
        return function (Builder $query, string $search) use ($column): Builder {
            $pattern = '%'.addcslashes(mb_strtolower($search), '\\%_').'%';

            return $query->whereRaw('LOWER('.$query->getGrammar()->wrap($column).') LIKE ?', [$pattern]);
        };
    }
}
