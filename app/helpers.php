<?php

use App\Enums\Locale;

if (! function_exists('lroute')) {
    /**
     * route() для текущего языка страницы: lroute('blog.show', $post)
     * на /ru/... даст /ru/blog/..., на казахской — /blog/....
     *
     * @param  mixed  $parameters  параметры маршрута, как у route()
     */
    function lroute(string $name, mixed $parameters = [], bool $absolute = true): string
    {
        return Locale::current()->route($name, $parameters, $absolute);
    }
}
