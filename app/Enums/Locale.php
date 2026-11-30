<?php

namespace App\Enums;

use Illuminate\Support\Facades\Route;

/**
 * Языки публичной части сайта.
 *
 * Адреса повторяют старый sait.kz, чтобы не потерять позиции в поиске:
 * казахский — основной и без префикса (sait.kz/services), остальные —
 * с префиксом (sait.kz/ru/services, /en/..., /zh/...).
 *
 * Каждый маршрут публичной части зарегистрирован четыре раза, с именами
 * «kk.services.index», «ru.services.index» и т.д. (см. routes/web.php).
 * Поэтому ссылку на ту же страницу на другом языке получаем простой
 * подменой префикса имени — без таблиц соответствия адресов.
 */
enum Locale: string
{
    case Kk = 'kk';
    case Ru = 'ru';
    case En = 'en';
    case Zh = 'zh';

    /** Язык по умолчанию: он же запасной, если перевода нет. */
    public const Default = self::Kk;

    /**
     * Текущий язык страницы. В админке app()->getLocale() = ru (язык
     * интерфейса Filament), это тоже валидное значение — поэтому вне
     * публичных маршрутов не полагаемся на current(), а указываем язык явно.
     */
    public static function current(): self
    {
        return self::tryFrom(app()->getLocale()) ?? self::Default;
    }

    /** Префикс адреса: у казахского его нет. */
    public function prefix(): string
    {
        return $this === self::Default ? '' : $this->value;
    }

    /** Подпись в переключателе языков. */
    public function shortLabel(): string
    {
        return match ($this) {
            self::Kk => 'kk',
            self::Ru => 'ru',
            self::En => 'en',
            self::Zh => '中',
        };
    }

    /** Полное название — для aria-label и админки. */
    public function label(): string
    {
        return match ($this) {
            self::Kk => 'Қазақша',
            self::Ru => 'Русский',
            self::En => 'English',
            self::Zh => '中文',
        };
    }

    /** Для og:locale. */
    public function ogLocale(): string
    {
        return match ($this) {
            self::Kk => 'kk_KZ',
            self::Ru => 'ru_RU',
            self::En => 'en_US',
            self::Zh => 'zh_CN',
        };
    }

    /**
     * Адрес именованного маршрута на этом языке.
     *
     * @param  string  $name  имя без языкового префикса, например «blog.show»
     * @param  mixed  $parameters  параметры маршрута, как у route()
     */
    public function route(string $name, mixed $parameters = [], bool $absolute = true): string
    {
        return route($this->value.'.'.$name, $parameters, $absolute);
    }

    /**
     * Адрес текущей страницы на этом языке — для переключателя языков и
     * hreflang. Параметры (slug статьи, категории) у всех языков общие,
     * поэтому подставляем их как есть. Query-строку (?page=2) сохраняем.
     *
     * Вне языковых маршрутов (404, служебные страницы) ведём на главную.
     */
    public function currentUrl(): string
    {
        $route = Route::current();
        $name = $route?->getName();

        if ($name === null || ! preg_match('/^(kk|ru|en|zh)\.(.+)$/', $name, $match)) {
            return $this->route('home');
        }

        $url = $this->route($match[2], $route->parameters());
        $query = request()->getQueryString();

        return $query ? $url.'?'.$query : $url;
    }

    /**
     * Имя текущего маршрута без языкового префикса: «kk.blog.show» → «blog.show».
     */
    public static function currentRouteName(): ?string
    {
        $name = Route::currentRouteName();

        return $name === null ? null : preg_replace('/^(kk|ru|en|zh)\./', '', $name);
    }
}
