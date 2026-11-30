{{--
  Хлебные крошки внутренних страниц: видимая строка навигации и та же
  цепочка в JSON-LD (BreadcrumbList). По разметке Google показывает в
  выдаче путь «Sait.kz › Қызметтер › Сайт» вместо голого адреса.

  Главная добавляется первой сама. Последний пункт — текущая страница:
  он без ссылки (в разметке у него тоже нет item — так рекомендует Google).

  @param  array<int, array{0: string, 1?: string|null}>  $items  [подпись, адрес]
--}}
@php
  $crumbs = [[__('site.nav.home'), lroute('home')], ...$items];
  $last = array_key_last($crumbs);

  $schema = [
      '@context' => 'https://schema.org',
      '@type' => 'BreadcrumbList',
      'itemListElement' => collect($crumbs)->map(fn (array $crumb, int $index): array => array_filter([
          '@type' => 'ListItem',
          'position' => $index + 1,
          'name' => $crumb[0],
          'item' => $index === $last ? null : ($crumb[1] ?? null),
      ]))->all(),
  ];
@endphp
<nav class="crumbs" aria-label="{{ __('site.nav.breadcrumbs') }}">
  <ol>
    @foreach ($crumbs as $index => $crumb)
      <li>
        @if ($index === $last || empty($crumb[1]))
          <span @if ($index === $last) aria-current="page" @endif>{{ $crumb[0] }}</span>
        @else
          <a href="{{ $crumb[1] }}">{{ $crumb[0] }}</a>
        @endif
      </li>
    @endforeach
  </ol>
</nav>
<script type="application/ld+json">@json($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG)</script>
