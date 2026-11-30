<?php

namespace App\Models\Concerns;

use App\Enums\Locale;

/**
 * Переводимые поля модели.
 *
 * Переводы лежат в той же строке таблицы, JSON-колонкой вида
 * {"kk": "...", "ru": "...", "en": "...", "zh": "..."}. Отдельная таблица
 * переводов здесь была бы лишней: языков четыре, и они не меняются.
 *
 * Модель перечисляет такие поля в свойстве $translatable — трейт сам
 * добавит им каст array. Читать на сайте — через t('title'): вернёт текст
 * текущего языка, а если его не заполнили — казахский (основной язык),
 * затем первый непустой. Так недопереведённая страница показывает
 * казахский текст, а не пустое место.
 *
 * Атрибут при этом остаётся массивом ($post->title['ru']) — это нужно
 * админке: поля формы там называются title.kk, title.ru и т.д.
 *
 * @property-read list<string> $translatable
 */
trait HasTranslations
{
    public function initializeHasTranslations(): void
    {
        $this->mergeCasts(array_fill_keys($this->translatable, 'array'));
    }

    /**
     * Текст поля на нужном языке с откатом на казахский.
     */
    public function t(string $attribute, Locale|string|null $locale = null): string
    {
        $values = $this->getAttribute($attribute);

        if (! is_array($values)) {
            return (string) $values;
        }

        $locale = $locale instanceof Locale ? $locale->value : ($locale ?? Locale::current()->value);

        foreach ([$locale, Locale::Default->value, ...array_keys($values)] as $key) {
            if (filled($values[$key] ?? null)) {
                return (string) $values[$key];
            }
        }

        return '';
    }

    /**
     * Есть ли у поля собственный текст на этом языке (без отката).
     */
    public function hasTranslation(string $attribute, Locale|string|null $locale = null): bool
    {
        $locale = $locale instanceof Locale ? $locale->value : ($locale ?? Locale::current()->value);

        return filled($this->getAttribute($attribute)[$locale] ?? null);
    }

    /**
     * JSON пишем без экранирования юникода: «Сайт», а не «Са…».
     *
     * Иначе поиск по таблице в админке (LIKE) не находит ни кириллицу, ни
     * китайский, а в базе тексты невозможно прочитать глазами. Читается
     * такой JSON так же, как экранированный.
     *
     * @param  mixed  $value
     * @param  int  $flags
     */
    protected function asJson($value, $flags = 0): string|false
    {
        return parent::asJson($value, $flags | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
