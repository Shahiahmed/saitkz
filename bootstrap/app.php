<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // На сервере с FastPanel запрос приходит так: браузер → nginx
        // (снимает https) → Apache на 127.0.0.1:81 → PHP. Без доверия
        // локальному прокси Laravel считает запрос http-шным и строит
        // ссылки на CSS, картинки и формы как http:// — на https-странице
        // браузер их блокирует. Доверяем только 127.0.0.1: заголовки
        // X-Forwarded-* от любого другого адреса по-прежнему игнорируются.
        $middleware->trustProxies(at: ['127.0.0.1', '::1']);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
