<?php

use App\Enums\Locale;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\LegacyRedirectController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PriceController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SitemapController;
use App\Http\Middleware\SetLocale;
use App\Models\PricePlan;
use App\Models\Project;
use Illuminate\Support\Facades\Route;

// Не больше 5 заявок в минуту с одного IP: живому человеку хватит,
// а спам-скрипт упрётся в 429. Адрес один на все языки — язык формы
// приходит скрытым полем locale.
Route::post('/leads', [LeadController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('leads.store');

// Карта сайта: старый сайт отдавал её по /sitemap — этот адрес уже
// указан в Яндекс.Вебмастере и Search Console, оставляем оба.
Route::get('/sitemap', SitemapController::class)->name('sitemap');
Route::get('/sitemap.xml', SitemapController::class);

// На старом сайте казахская версия иногда открывалась с префиксом /kz/.
// Такие ссылки остались во внешних источниках — склеиваем их 301-м
// редиректом с адресом без префикса, чтобы вес страниц не делился.
Route::get('/kz/{path?}', LegacyRedirectController::class)->where('path', '.*');

/*
 * Публичная часть на четырёх языках.
 *
 * Одна и та же группа маршрутов регистрируется для каждого языка:
 *   kk — без префикса: /services, /blog/slug
 *   ru — /ru/services, /ru/blog/slug (и так же en, zh)
 * Имена маршрутов получают префикс языка: kk.home, ru.blog.show.
 * В шаблонах ссылки строит lroute('blog.show', $post) — она сама
 * подставит язык текущей страницы.
 */
foreach (Locale::cases() as $locale) {
    Route::prefix($locale->prefix())
        ->name($locale->value.'.')
        ->middleware(SetLocale::class.':'.$locale->value)
        ->group(function () use ($locale): void {
            Route::get('/', HomeController::class)->name('home');

            Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
            Route::get('/services/{category}', [ServiceController::class, 'category'])->name('services.category');
            Route::get('/service/{service}', [ServiceController::class, 'show'])->name('services.show');

            Route::get('/prices', PriceController::class)->name('prices.index');
            Route::get('/prices/{category}', PriceController::class)
                ->whereIn('category', PricePlan::CATEGORIES)
                ->name('prices.category');

            Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');
            Route::get('/portfolio/{category}', [PortfolioController::class, 'index'])
                ->whereIn('category', Project::CATEGORIES)
                ->name('portfolio.category');

            Route::get('/blogs', [PostController::class, 'index'])->name('blog.index');
            Route::get('/blogs/{category}', [PostController::class, 'category'])->name('blog.category');
            Route::get('/blog/{post}', [PostController::class, 'show'])->name('blog.show');

            // Временный адрес списка статей из первой версии нового сайта.
            Route::permanentRedirect('/blog', '/'.ltrim($locale->prefix().'/blogs', '/'));

            Route::get('/contacts', ContactController::class)->name('contacts');
        });
}
