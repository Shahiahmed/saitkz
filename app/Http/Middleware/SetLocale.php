<?php

namespace App\Http\Middleware;

use App\Enums\Locale;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Ставит язык страницы по группе маршрутов: язык приходит параметром
 * middleware (SetLocale:ru), а не из адреса или cookie. Так один и тот
 * же адрес всегда отдаёт один и тот же язык — это важно для поисковиков
 * и кеша: /ru/services всегда русская, / — всегда казахская.
 */
class SetLocale
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $locale): Response
    {
        app()->setLocale((Locale::tryFrom($locale) ?? Locale::Default)->value);

        return $next($request);
    }
}
