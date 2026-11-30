{{--
  Ряд чипов-разделов над списком (услуги, портфолио, блог). Это обычные
  ссылки на страницы разделов, а не JS-фильтр: у каждого раздела свой
  адрес, свой заголовок и своё место в sitemap — как на старом сайте.

  @param  array<int, array{label: string, url: string, active: bool}>  $chips
  @param  string  $label  aria-label навигации
--}}
<nav class="filter-chips reveal" aria-label="{{ $label }}">
  @foreach ($chips as $chip)
    <a href="{{ $chip['url'] }}" @class(['chip', 'is-selected' => $chip['active']]) @if ($chip['active']) aria-current="page" @endif>{{ $chip['label'] }}</a>
  @endforeach
</nav>
