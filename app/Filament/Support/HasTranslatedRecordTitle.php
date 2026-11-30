<?php

namespace App\Filament\Support;

use App\Enums\Locale;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;

/**
 * Заголовок записи для ресурса, у модели которого название — переводимое
 * поле (JSON {kk, ru, en, zh}).
 *
 * Штатный Resource::getRecordTitle() вернул бы массив, и хлебные крошки,
 * заголовок страницы «Редактировать …» и уведомления упали бы. Берём
 * казахский текст — основной язык сайта, он заполнен всегда.
 */
trait HasTranslatedRecordTitle
{
    public static function getRecordTitle(?Model $record): string|Htmlable|null
    {
        if ($record === null) {
            return static::getModelLabel();
        }

        return $record->t(static::getRecordTitleAttribute(), Locale::Default) ?: static::getModelLabel();
    }
}
