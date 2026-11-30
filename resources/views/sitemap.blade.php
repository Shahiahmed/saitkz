{!! '<'.'?xml version="1.0" encoding="UTF-8"?'.'>' !!}
{{--
  Карта сайта. Каждая страница — по записи на каждый язык; внутри записи
  перечислены все её языковые версии (xhtml:link) и x-default, как того
  требует Google для многоязычных сайтов. XML-заголовок выведен строкой,
  чтобы PHP не принял «<?xml» за открывающий тег.

  @param  list<array{route: string, params: mixed, lastmod: ?string, priority: string}>  $pages
  @param  list<\App\Enums\Locale>  $locales
--}}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
@foreach ($pages as $page)
@foreach ($locales as $locale)
  <url>
    <loc>{{ $locale->route($page['route'], $page['params']) }}</loc>
@foreach ($locales as $alternate)
    <xhtml:link rel="alternate" hreflang="{{ $alternate->value }}" href="{{ $alternate->route($page['route'], $page['params']) }}"/>
@endforeach
    <xhtml:link rel="alternate" hreflang="x-default" href="{{ \App\Enums\Locale::Default->route($page['route'], $page['params']) }}"/>
@if ($page['lastmod'])
    <lastmod>{{ $page['lastmod'] }}</lastmod>
@endif
    <priority>{{ $page['priority'] }}</priority>
  </url>
@endforeach
@endforeach
</urlset>
