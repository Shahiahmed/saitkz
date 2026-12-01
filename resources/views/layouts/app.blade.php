{{--
  Общий каркас всех публичных страниц: <head>, спрайт иконок, шапка,
  подвал и плавающая кнопка WhatsApp. Перенесён из статичного
  sait/index.html почти без изменений.

  Язык страницы задаёт группа маршрутов (middleware SetLocale), поэтому
  все тексты здесь — через __('site.*'), а ссылки — через lroute(), который
  сам подставит префикс текущего языка (/ru, /en, /zh или ничего для kk).

  $home — адрес главной для якорных ссылок шапки. На самой главной он
  пустой: «#works» прокручивает страницу без перезагрузки. На внутренних
  страницах это полный адрес главной текущего языка: «/ru#works».
--}}
@use('App\Enums\Locale')
@php
  $locale = Locale::current();
  $home = Locale::currentRouteName() === 'home' ? '' : lroute('home');
@endphp
<!DOCTYPE html>
<html lang="{{ $locale->value }}" class="light">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', __('site.meta.title'))</title>
    <meta name="description" content="@yield('description', __('site.meta.description'))">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{--
      SEO для четырёх языков.

      canonical — адрес этой же страницы на этом же языке (со ?page=N, если
      он есть: вторая страница блога — самостоятельная страница, а не дубль
      первой).

      hreflang — та же страница на остальных языках. Поисковик по ним
      понимает, что /ru/services и /services — переводы, а не копии, и
      показывает человеку версию на его языке. x-default — казахская: она
      основная и открывается без префикса.
    --}}
    <link rel="canonical" href="{{ $locale->currentUrl() }}">
    @foreach (Locale::cases() as $alternate)
      <link rel="alternate" hreflang="{{ $alternate->value }}" href="{{ $alternate->currentUrl() }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ Locale::Default->currentUrl() }}">

    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="Sait.kz">
    <meta property="og:title" content="@yield('title', __('site.meta.title'))">
    <meta property="og:description" content="@yield('description', __('site.meta.description'))">
    <meta property="og:url" content="{{ $locale->currentUrl() }}">
    <meta property="og:locale" content="{{ $locale->ogLocale() }}">
    @foreach (Locale::cases() as $alternate)
      @continue($alternate === $locale)
      <meta property="og:locale:alternate" content="{{ $alternate->ogLocale() }}">
    @endforeach
    @hasSection('og_image')
      <meta property="og:image" content="@yield('og_image')">
    @endif
    {{-- Фирменная «S» со старого сайта (sait.kz/static/fav/). Набор из трёх
         файлов в public/ покрывает всё нужное: .ico — вкладки и закладки
         (внутри 16/32/48 px), 192 px — Android и поиск Google, который берёт
         иконку кратную 48 px, 180 px — ярлык на экране iPhone. --}}
    <link rel="icon" href="/favicon.ico" sizes="48x48">
    <link rel="icon" type="image/png" href="/icon-192.png" sizes="192x192">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    {{-- Цвет панели браузера на телефоне — как фон страницы в каждой теме. --}}
    <meta name="theme-color" content="#0b0f14" media="(prefers-color-scheme: dark)">
    <meta name="theme-color" content="#ffffff" media="(prefers-color-scheme: light)">
    <meta name="color-scheme" content="dark light">

    {{--
      Тема выставляется ДО первой отрисовки, иначе у пользователя со светлой
      темой мелькнёт тёмный фон. Ключ должен совпадать с app.js.
    --}}
    <script>
      (function () {
        try {
          var saved = localStorage.getItem('sait-theme');
          var theme = saved === 'light' || saved === 'dark' ? saved : 'light';
          document.documentElement.classList.remove('dark', 'light');
          document.documentElement.classList.add(theme);
        } catch (e) {
          document.documentElement.classList.add('light');
        }
      })();
    </script>

    {{--
      Две гарнитуры, обе кириллические по происхождению.

      Geologica — заголовки и крупный набор. Golos Text — весь остальной
      текст и интерфейс.

      Почему не то, что стояло раньше. Проверка через canvas measureText
      (сравниваем ширину глифа в гарнитуре и в подменном шрифте) показала:
      у Playfair Display нет казахских Ә ә Ғ ғ Қ қ Ң ң Ө ө Ү ү Һ һ. В
      заголовке первого экрана их рисовала подмена — Times/Georgia, — то есть
      главная строка сайта была набрана двумя разными шрифтами вперемешку.
      Для сайта, где казахский основной язык, это неприемлемо.

      У Geologica и Golos Text все казахские буквы свои. Заодно ушла Inter —
      самый узнаваемый «шрифт по умолчанию» современного веба.
    --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geologica:wght@400;500;600;700&family=Golos+Text:wght@400;500;600;700&display=swap" rel="stylesheet">
    {{-- ?v= — время изменения файла. nginx отдаёт assets с кешем на 30 дней,
         и без версии браузер после обновления сайта показывал бы старые стили. --}}
    <link rel="stylesheet" href="{{ asset('assets/styles.css') }}?v={{ filemtime(public_path('assets/styles.css')) }}">
    @stack('head')
  </head>


  <body>
    {{--
      Слой, по которому за курсором тянется зелёный дым. Лежит фоном под всей
      страницей: fixed во весь экран, z-index -1, pointer-events отключены,
      чтобы он не перехватывал ни клики, ни выделение текста.
      Стоит первым в body намеренно — фон должен быть под содержимым.
      aria-hidden: для скринридера это пустой холст, читать в нём нечего.
      Без JS, без WebGL, на телефоне и при «уменьшить движение» останется
      просто незаметный пустой элемент — см. assets/fluid.js.
    --}}
    <canvas id="fluid" aria-hidden="true"></canvas>

    {{--
      Логотип клиента из /static/images/logo.svg, разложенный на две части:
      «S» держит фирменный зелёный жёстко, надпись идёт currentColor и потому
      сама перекрашивается под тему. Определён один раз, дальше — через <use>.
    --}}
    <svg width="0" height="0" style="position: absolute" aria-hidden="true" focusable="false">
      <symbol id="brand-logo" viewBox="0 0 1249.33 260.54">
        <path fill="currentColor" d="M217.66 33.67c26.33,23.84 42.87,58.29 42.87,96.6 0,71.95 -58.32,130.27 -130.27,130.27 -31.34,0 -60.1,-11.07 -82.58,-29.52l12.3 -26.04c4.2,1.82 8.25,3.46 12.14,4.92 5.28,1.98 10.65,3.58 16.12,4.81 5.47,1.23 11.12,2.12 16.97,2.69 5.85,0.56 12.35,0.85 19.52,0.85 11.31,0 22.35,-1.09 33.1,-3.25 10.75,-2.17 19.94,-5.89 27.53,-11.22 5.89,-3.96 10.65,-9.15 14.29,-15.56 3.63,-6.41 5.42,-14.19 5.42,-23.24 0,-6.98 -1.04,-13.01 -3.11,-18.01 -2.07,-5 -5,-9.38 -8.77,-13.15 -5.66,-5.52 -12.59,-9.76 -20.79,-12.78 -8.2,-3.02 -16.55,-5.28 -25.03,-6.79l-34.51 -6.22c-3.02,-0.57 -6.22,-1.32 -9.62,-2.17 -3.39,-0.85 -6.32,-2.21 -8.77,-4.1 -2.07,-1.32 -3.68,-2.78 -4.81,-4.38 -1.13,-1.6 -1.7,-3.63 -1.7,-6.08 0,-6.04 2.55,-10.89 7.64,-14.47 4.15,-3.02 9.38,-5 15.7,-5.94 6.32,-0.94 12.96,-1.41 19.94,-1.41 9.05,0 18.11,1.08 27.16,3.25 7.66,1.83 15.52,4.58 23.58,8.24l4.43 2.09 6.48 3.06 24.76 -52.42z"/>
        <path fill="#3db166" d="M130.27 0c28.33,0 54.54,9.05 75.92,24.41l-14.92 31.57c-10.23,-4.68 -19.91,-8.03 -29.04,-10.06 -11.03,-2.4 -21.92,-3.63 -32.67,-3.63 -10.75,0 -20.74,1.13 -29.98,3.39 -9.24,2.26 -17.07,5.85 -23.48,10.75 -5.28,3.77 -9.52,8.53 -12.73,14.29 -3.21,5.75 -4.81,12.59 -4.81,20.51 0,6.6 0.9,12.26 2.69,16.97 1.79,4.71 4.29,8.77 7.45,12.16 4.34,4.34 9.66,7.78 15.98,10.33 6.27,2.55 13.3,4.48 21.03,5.8l37.53 6.51c4.86,0.94 9.48,2.12 13.81,3.54 4.34,1.41 8.01,3.16 10.98,5.23 2.08,1.7 3.73,3.68 4.95,5.94 1.23,2.26 1.84,5 1.84,8.2 0,6.41 -2.26,11.41 -6.79,14.99 -5.09,3.77 -11.13,6.32 -18.1,7.64 -6.98,1.32 -15.56,1.98 -25.74,1.98 -18.86,0 -38.66,-4.15 -59.4,-12.45l-6.48 -3.06 -21.65 45.83c-22.69,-23.44 -36.65,-55.38 -36.65,-90.58 0,-71.95 58.32,-130.27 130.27,-130.27z"/>
        <path fill="currentColor" d="M409.57 101.5c0,-7.67 1.55,-14.3 4.66,-19.87 3.1,-5.57 7.22,-10.19 12.33,-13.84 6.21,-4.75 13.79,-8.22 22.75,-10.41 8.95,-2.19 18.64,-3.29 29.05,-3.29 10.41,0 20.97,1.19 31.66,3.52 10.69,2.38 22.15,6.62 34.4,12.74l-10.96 23.21c-9.32,-4.57 -18.36,-7.9 -27.13,-10 -8.77,-2.1 -17.54,-3.15 -26.31,-3.15 -6.76,0 -13.2,0.46 -19.32,1.37 -6.12,0.92 -11.19,2.83 -15.21,5.76 -4.93,3.47 -7.4,8.18 -7.4,14.02 0,2.37 0.55,4.34 1.64,5.89 1.1,1.55 2.65,2.97 4.66,4.25 2.38,1.83 5.21,3.15 8.5,3.97 3.29,0.82 6.4,1.55 9.32,2.1l33.44 6.03c8.22,1.46 16.31,3.65 24.26,6.58 7.95,2.92 14.66,7.03 20.15,12.38 3.65,3.65 6.48,7.9 8.49,12.74 2.01,4.84 3.02,10.69 3.02,17.45 0,8.77 -1.74,16.31 -5.25,22.52 -3.52,6.21 -8.13,11.23 -13.84,15.07 -7.35,5.16 -16.26,8.77 -26.68,10.87 -10.41,2.1 -21.1,3.15 -32.07,3.15 -6.94,0 -13.25,-0.27 -18.91,-0.82 -5.66,-0.55 -11.15,-1.41 -16.45,-2.6 -5.3,-1.19 -10.51,-2.74 -15.62,-4.66 -5.12,-1.92 -10.51,-4.16 -16.17,-6.72l9.04 -24.12c20.1,8.04 39.28,12.06 57.56,12.06 9.86,0 18.18,-0.64 24.94,-1.92 6.76,-1.28 12.61,-3.75 17.54,-7.4 4.39,-3.47 6.58,-8.31 6.58,-14.53 0,-3.11 -0.59,-5.76 -1.78,-7.95 -1.19,-2.19 -2.79,-4.11 -4.8,-5.76 -2.88,-2.01 -6.44,-3.7 -10.64,-5.07 -4.2,-1.37 -8.68,-2.51 -13.38,-3.42l-36.36 -6.3c-7.49,-1.28 -14.3,-3.15 -20.37,-5.62 -6.12,-2.47 -11.28,-5.8 -15.48,-10 -3.06,-3.29 -5.48,-7.22 -7.22,-11.78 -1.73,-4.57 -2.6,-10.05 -2.6,-16.45zm239.54 -16.99l60.85 137.04 -31.79 0 -10.69 -24.39 -67.42 0 -10.69 24.39 -30.97 0 60.85 -137.04 29.87 0zm-37.82 86.33l44.67 0 -21.38 -53.72 -1.92 0 -21.38 53.72zm148.55 -86.33l0 137.04 -29.33 0 0 -137.04 29.33 0zm20.83 0l127.17 0 0 26.31 -49.06 0 0 110.73 -29.33 0 0 -110.73 -48.79 0 0 -26.31zm143.62 120.32c0,-5.3 1.69,-9.68 5.07,-13.16 3.38,-3.47 7.9,-5.21 13.57,-5.21 5.85,0 10.46,1.74 13.84,5.21 3.38,3.47 5.07,7.86 5.07,13.16 0,5.3 -1.69,9.64 -5.07,13.02 -3.38,3.38 -7.99,5.07 -13.84,5.07 -5.66,0 -10.19,-1.69 -13.57,-5.07 -3.38,-3.38 -5.07,-7.72 -5.07,-13.02zm90.17 -120.32l0 52.08 23.57 0 37.55 -52.08 34.53 0 -47.14 64.13 50.43 72.9 -35.36 0 -39.19 -58.65 -24.39 0 0 58.65 -29.33 0 0 -137.04 29.33 0zm234.88 137.04l-119.22 0 0 -21.1 76.47 -91.27 -23.02 0.82 -51.25 0 0 -25.49 114.56 0 0 20.01 -76.74 91.82 20.83 -0.82 58.38 0 0 26.04z"/>
        <polygon fill="currentColor" points="322.9,0 322.9,260.54 309.51,260.54 309.51,0 "/>
      </symbol>

      {{--
        Иконки интерфейса. Раньше здесь были эмодзи: на Windows, iOS и Android
        они рисуются тремя разными наборами и спорят с линейной графикой
        шапки. Один набор линейных иконок (контур 1.75, скругления как у
        Lucide) держит стиль на любой системе и красится через currentColor.
      --}}
      <symbol id="i-calc" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <rect x="4" y="2" width="16" height="20" rx="2"/><path d="M8 6h8M16 14v4M8 10h.01M12 10h.01M16 10h.01M8 14h.01M12 14h.01M8 18h.01M12 18h.01"/>
      </symbol>
      <symbol id="i-bolt" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <path d="M13 2 4.5 13.5H12L11 22l8.5-11.5H12z"/>
      </symbol>
      <symbol id="i-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round">
        <path d="M20 6 9 17l-5-5"/>
      </symbol>
      <symbol id="i-clock" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
      </symbol>
      <symbol id="i-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <path d="M5 12h14M13 6l6 6-6 6"/>
      </symbol>
      {{-- Иконки направлений услуг для карточек на главной. id = «i-svc-» +
           slug раздела, поэтому partial home/services берёт иконку прямо
           из ключа массива services.items, без отдельной таблицы. --}}
      <symbol id="i-svc-website" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <rect x="2" y="4" width="20" height="16" rx="2"/><path d="M2 9h20M6 6.5h.01M9 6.5h.01M7 13l-2 2 2 2M17 13l2 2-2 2M13 12l-2 6"/>
      </symbol>
      <symbol id="i-svc-design" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <path d="M12 22a10 10 0 1 1 10-10c0 2.5-2 3.5-4 3.5h-2.5a2 2 0 0 0-1.5 3.3c.6.7.4 3.2-2 3.2Z"/><circle cx="7.5" cy="10.5" r="1"/><circle cx="11" cy="6.5" r="1"/><circle cx="16" cy="8" r="1"/>
      </symbol>
      <symbol id="i-svc-server" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <rect x="3" y="3" width="18" height="7" rx="2"/><rect x="3" y="14" width="18" height="7" rx="2"/><path d="M7 6.5h.01M7 17.5h.01M11 6.5h6M11 17.5h6"/>
      </symbol>
      <symbol id="i-svc-marketing" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <path d="M3 11v2a1 1 0 0 0 1 1h3l6 5V5L7 10H4a1 1 0 0 0-1 1ZM17 8.5a5 5 0 0 1 0 7M19.5 6a8.5 8.5 0 0 1 0 12"/>
      </symbol>
      <symbol id="i-svc-photo-video" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <path d="M4 7h3l2-3h6l2 3h3a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2Z"/><circle cx="12" cy="13" r="3.5"/>
      </symbol>
      <symbol id="i-svc-app" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <rect x="6" y="2" width="12" height="20" rx="3"/><path d="M11 18h2"/>
      </symbol>
      <symbol id="i-wa" viewBox="0 0 24 24">
        <path fill="currentColor" d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.46 1.32 4.97L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22h.01c5.46 0 9.91-4.45 9.91-9.91C21.96 6.45 17.5 2 12.04 2Zm0 18.15h-.01a8.23 8.23 0 0 1-4.19-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.19 8.19 0 0 1-1.26-4.38c0-4.54 3.7-8.23 8.25-8.23a8.24 8.24 0 0 1 8.24 8.24c0 4.54-3.7 8.23-8.24 8.23Zm4.52-6.16c-.25-.12-1.47-.72-1.69-.8-.23-.09-.39-.13-.56.12-.16.25-.64.8-.79.97-.14.16-.29.19-.54.06-.25-.12-1.05-.39-2-1.23-.74-.66-1.24-1.47-1.38-1.72-.15-.25-.02-.39.11-.51.11-.11.25-.29.37-.43.13-.15.17-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.83-.2-.48-.41-.41-.56-.42h-.48c-.16 0-.43.06-.65.31-.23.25-.87.85-.87 2.07 0 1.22.89 2.4 1.01 2.57.12.16 1.75 2.67 4.23 3.74.59.26 1.05.41 1.41.52.6.19 1.14.16 1.57.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.08.14-1.19-.06-.1-.22-.17-.47-.29Z"/>
      </symbol>
    </svg>

    {{-- ====================================================================
         Шапка
         ==================================================================== --}}
    <header class="header" id="header">
      <div class="shell header-inner">
        <a href="{{ lroute('home') }}" class="logo" aria-label="{{ __('site.nav.logo') }}">
          <svg viewBox="0 0 1249.33 260.54" role="img" aria-hidden="true"><use href="#brand-logo"></use></svg>
        </a>

        {{--
          Разделы, у которых есть своя страница (услуги, портфолио, блог,
          контакты), ведут на неё — это обычные ссылки, которые поисковик
          проходит и по которым передаёт вес. Цены — только блок главной,
          поэтому остаются якорем.
        --}}
        <nav class="nav" aria-label="{{ __('site.nav.main') }}">
          <a href="{{ lroute('portfolio.index') }}" @class(['is-current' => request()->routeIs('*.portfolio.*')])>{{ __('site.nav.works') }}</a>
          <a href="{{ lroute('prices.index') }}" @class(['is-current' => request()->routeIs('*.prices.*')])>{{ __('site.nav.pricing') }}</a>
          <a href="{{ lroute('services.index') }}" @class(['is-current' => request()->routeIs('*.services.*')])>{{ __('site.nav.services') }}</a>
          <a href="{{ $home }}#process">{{ __('site.nav.process') }}</a>
          <a href="{{ lroute('blog.index') }}" @class(['is-current' => request()->routeIs('*.blog.*')])>{{ __('site.nav.blog') }}</a>
          <a href="{{ lroute('contacts') }}" @class(['is-current' => request()->routeIs('*.contacts')])>{{ __('site.nav.contacts') }}</a>
        </nav>

        <div class="header-actions">
          <a href="tel:+77789997179" class="header-phone">+7 778 999 71 79</a>

          {{--
            Переключатель — обычные ссылки на эту же страницу на другом
            языке. Без JS, и поисковик по ним находит все версии.
            hreflang и lang подсказывают браузеру и скринридеру язык цели.
          --}}
          <nav class="lang" aria-label="{{ __('site.nav.language') }}">
            @foreach (Locale::cases() as $item)
              <a
                href="{{ $item->currentUrl() }}"
                hreflang="{{ $item->value }}"
                lang="{{ $item->value }}"
                title="{{ $item->label() }}"
                @class(['is-active' => $item === $locale])
                @if ($item === $locale) aria-current="true" @endif
              >{{ $item->shortLabel() }}</a>
            @endforeach
          </nav>

          <button type="button" class="icon-btn" id="theme-toggle" aria-label="{{ __('site.nav.theme') }}">
            <svg data-theme-icon="dark" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <svg data-theme-icon="light" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true" hidden>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
            </svg>
          </button>

          <button type="button" class="icon-btn burger" id="burger" aria-label="{{ __('site.nav.menu') }}" aria-expanded="false" aria-controls="mobile-nav">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-width="1.6" d="M4 8h16M4 16h16" />
            </svg>
          </button>
        </div>

        {{-- Прогресс чтения. aria-hidden: для скринридера это шум, положение
             в документе он и так знает. --}}
        <div class="progress" id="progress" aria-hidden="true"></div>
      </div>

      <div class="mobile-nav" id="mobile-nav">
        <div>
          <div class="shell">
            <a href="{{ lroute('portfolio.index') }}">{{ __('site.nav.works') }}</a>
            <a href="{{ lroute('prices.index') }}">{{ __('site.nav.pricing') }}</a>
            <a href="{{ lroute('services.index') }}">{{ __('site.nav.services') }}</a>
            <a href="{{ $home }}#about">{{ __('site.nav.about') }}</a>
            <a href="{{ $home }}#process">{{ __('site.nav.process') }}</a>
            <a href="{{ $home }}#reviews">{{ __('site.nav.reviews') }}</a>
            <a href="{{ lroute('blog.index') }}">{{ __('site.nav.blog') }}</a>
            <a href="{{ lroute('contacts') }}">{{ __('site.nav.contacts') }}</a>
            <a href="tel:+77789997179">+7 778 999 71 79</a>
          </div>
        </div>
      </div>
    </header>

    <main>
      @yield('content')
    </main>

    {{-- ====================================================================
         Подвал
         ==================================================================== --}}
    <footer class="footer">
      <div class="shell footer-inner">
        <a href="{{ lroute('home') }}" class="logo" aria-label="{{ __('site.nav.logo') }}">
          <svg viewBox="0 0 1249.33 260.54" role="img" aria-hidden="true"><use href="#brand-logo"></use></svg>
        </a>

        {{-- Ссылки на все разделы из подвала — ещё один путь, по которому
             поисковик доходит до внутренних страниц. --}}
        <nav class="footer-nav" aria-label="{{ __('site.nav.main') }}">
          <a href="{{ lroute('services.index') }}">{{ __('site.nav.services') }}</a>
          <a href="{{ lroute('prices.index') }}">{{ __('site.nav.pricing') }}</a>
          <a href="{{ lroute('portfolio.index') }}">{{ __('site.nav.works') }}</a>
          <a href="{{ lroute('blog.index') }}">{{ __('site.nav.blog') }}</a>
          <a href="{{ lroute('contacts') }}">{{ __('site.nav.contacts') }}</a>
          <a href="{{ route('sitemap') }}">Sitemap</a>
        </nav>

        <p class="meta">© {{ now()->year }} {{ __('site.footer.rights') }}</p>
      </div>
    </footer>

    {{-- ====================================================================
         Кнопка WhatsApp
         --------------------------------------------------------------------
         Стоит после подвала, а не внутри <main>: это надстройка над
         страницей, а не часть её содержания. В конце документа она к тому же
         последняя в порядке табуляции — не перехватывает Tab у навигации.

         position: fixed, а не absolute. absolute считает координаты от
         страницы, и кнопка уехала бы вверх при первом же прокруте; fixed
         считает от окна, поэтому она держится в углу всегда — именно этого
         от такой кнопки и ждут.

         Ссылка, а не кнопка со скриптом: wa.me сам решает, куда вести —
         в приложение на телефоне, в WhatsApp Web на компьютере. Работает
         без JS, открывается в новой вкладке, чтобы не терять страницу.

         Текст в ?text= подставится в поле ввода. Человеку остаётся нажать
         «отправить», а вы получаете сообщение, из которого сразу видно, с
         какого сайта пришли.
         ==================================================================== --}}
    <a
      class="wa"
      href="https://wa.me/77789997179?text={{ rawurlencode(__('site.wa.text')) }}"
      target="_blank"
      rel="noopener"
      aria-label="{{ __('site.wa.label') }}"
    >
      {{-- Иконка вписана инлайном, а не в спрайт: она здесь одна, и лишний
           <use> ничего бы не сэкономил. aria-hidden — подпись уже есть в
           aria-label ссылки, иначе скринридер прочитает её дважды. --}}
      <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.46 1.32 4.97L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22h.01c5.46 0 9.91-4.45 9.91-9.91C21.96 6.45 17.5 2 12.04 2Zm0 18.15h-.01a8.23 8.23 0 0 1-4.19-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.19 8.19 0 0 1-1.26-4.38c0-4.54 3.7-8.23 8.25-8.23a8.24 8.24 0 0 1 8.24 8.24c0 4.54-3.7 8.23-8.24 8.23Zm4.52-6.16c-.25-.12-1.47-.72-1.69-.8-.23-.09-.39-.13-.56.12-.16.25-.64.8-.79.97-.14.16-.29.19-.54.06-.25-.12-1.05-.39-2-1.23-.74-.66-1.24-1.47-1.38-1.72-.15-.25-.02-.39.11-.51.11-.11.25-.29.37-.43.13-.15.17-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.83-.2-.48-.41-.41-.56-.42h-.48c-.16 0-.43.06-.65.31-.23.25-.87.85-.87 2.07 0 1.22.89 2.4 1.01 2.57.12.16 1.75 2.67 4.23 3.74.59.26 1.05.41 1.41.52.6.19 1.14.16 1.57.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.08.14-1.19-.06-.1-.22-.17-.47-.29Z"/>
      </svg>
    </a>

    {{-- Строки для app.js (калькулятор, сообщения формы, текст WhatsApp)
         на языке страницы. Читаются там через t('key'). --}}
    <script>window.SAIT_I18N = @json(__('site.js'));</script>
    <script src="{{ asset('assets/app.js') }}?v={{ filemtime(public_path('assets/app.js')) }}"></script>
    {{-- defer: фоновое украшение не должно задерживать разбор страницы. --}}
    <script src="{{ asset('assets/fluid.js') }}" defer></script>
  </body>
</html>
