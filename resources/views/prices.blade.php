{{--
  Страница «Бағалар»: /prices — все пакеты, /prices/{раздел} — один раздел.

  Сверху — заголовок и плитки «раздел · от X ₸» (только на общей
  странице: на странице раздела они повторяли бы чипсы). Ниже — чипсы
  разделов со счётчиком пакетов, карточки пакетов, сноска и форма заявки.
  Кнопка «Тапсырыс беру» на карточке ведёт к форме и заранее отмечает в
  ней чип направления (см. app.js, data-pick-service) — человеку не нужно
  повторять, что он выбрал.

  @param  string|null  $current  ключ открытого раздела
  @param  \Illuminate\Support\Collection<string, \Illuminate\Support\Collection<int, \App\Models\PricePlan>>  $byCategory
  @param  \Illuminate\Support\Collection<int, \App\Models\PricePlan>  $plans
  @param  array<string, string>  $services  Lead::SERVICES
  @param  array<string, string>  $budgets  Lead::BUDGETS
--}}
@extends('layouts.app')

@php
  $categoryLabels = __('site.prices.categories');
  $heading = $current ? $categoryLabels[$current].' — '.mb_strtolower(__('site.prices.title')) : __('site.prices.heading');
  $money = fn (int $price): string => __('site.prices.from', ['price' => number_format($price, 0, '', ' ')]);

  // Какой чип формы отметить по кнопке пакета: у сайтов и дизайна свои
  // чипы, SEO — свой, остальное (реклама, SMM) идёт с чипом по умолчанию.
  $formChips = ['website' => 'Сайт жасау', 'design' => 'Дизайн / Бренд', 'seo' => 'SEO жылжыту', 'support' => 'Сервер / Қауіпсіздік'];
@endphp

@section('title', ($current ? $categoryLabels[$current].' — ' : '').__('site.prices.title').' — Sait.kz')
@section('description', __('site.prices.description'))

@section('content')
  <section class="section page-top">
    <div class="shell">
      @include('partials.breadcrumbs', ['items' => $current
          ? [[__('site.nav.pricing'), lroute('prices.index')], [$categoryLabels[$current]]]
          : [[__('site.nav.pricing')]]])

      <div class="prices-hero">
        <div>
          <p class="meta">{{ __('site.nav.pricing') }}</p>
          <h1 class="page-title">{{ $heading }}</h1>
          <p class="head-lead">{{ __('site.prices.lead') }}</p>
          <div class="hero-cta">
            <a href="#contacts" class="btn btn-primary">{{ __('site.prices.calc') }}</a>
          </div>
        </div>

        @unless ($current)
          <ul class="price-tiles">
            @foreach ($byCategory as $key => $items)
              <li>
                <a href="{{ lroute('prices.category', $key) }}" class="price-tile">
                  <span>{{ $categoryLabels[$key] }}</span>
                  <b>{{ $money($items->min('price')) }}</b>
                </a>
              </li>
            @endforeach
          </ul>
        @endunless
      </div>

      @include('partials.filter-chips', [
          'label' => __('site.nav.pricing'),
          'chips' => [
              ['label' => __('site.prices.all').' · '.$byCategory->flatten(1)->count(), 'url' => lroute('prices.index'), 'active' => $current === null],
              ...$byCategory->map(fn ($items, $key) => [
                  'label' => $categoryLabels[$key].' · '.$items->count(),
                  'url' => lroute('prices.category', $key),
                  'active' => $current === $key,
              ])->values()->all(),
          ],
      ])

      <ul class="plan-grid">
        @foreach ($plans as $plan)
          <li class="reveal">
            <article @class(['plan', 'is-popular' => $plan->is_popular])>
              <div class="plan-top">
                <span class="case-tag">{{ $categoryLabels[$plan->category] ?? $plan->category }}</span>
                @if ($plan->is_popular)
                  <span class="plan-badge">{{ __('site.prices.popular') }}</span>
                @endif
              </div>
              <h2 class="plan-name">{{ $plan->t('name') }}</h2>
              <p class="plan-price">
                <b>{{ $money($plan->price) }}</b>
                <span>{{ __('site.prices.periods.'.$plan->period) }}</span>
              </p>
              @if ($plan->t('term'))
                <p class="plan-term">
                  <svg class="ico" aria-hidden="true"><use href="#i-clock"></use></svg>
                  {{ $plan->t('term') }}
                </p>
              @endif
              @if ($plan->featureList())
                <ul class="plan-features">
                  @foreach ($plan->featureList() as $feature)
                    <li><svg class="ico" aria-hidden="true"><use href="#i-check"></use></svg><span>{{ $feature }}</span></li>
                  @endforeach
                </ul>
              @endif
              <a href="#contacts" class="btn {{ $plan->is_popular ? 'btn-primary' : 'btn-secondary' }} plan-btn"
                 @isset($formChips[$plan->category]) data-pick-service="{{ $formChips[$plan->category] }}" @endisset>{{ __('site.prices.order') }}</a>
            </article>
          </li>
        @endforeach
      </ul>

      <p class="plan-note">{{ __('site.prices.note') }}</p>
    </div>
  </section>

  <section class="section" id="contacts">
    <div class="shell">
      <div class="head reveal">
        <p class="meta">{{ __('site.prices.calc') }}</p>
        <div>
          <h2>{{ __('site.prices.form_title') }}</h2>
          <p class="head-lead">{{ __('site.prices.form_lead') }}</p>
        </div>
      </div>

      <div class="contact-grid">
        <div class="reveal">
          @include('partials.contact-list')
        </div>

        @include('partials.lead-form', ['services' => $services, 'budgets' => $budgets])
      </div>
    </div>
  </section>
@endsection
