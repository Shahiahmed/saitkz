{{--
  Услуги: все (/services) или раздел (/services/website). Адреса как на
  старом sait.kz — набранные за годы позиции в поиске остаются на месте.

  Порядок блоков — как у агентских страниц услуг: заголовок с вводным
  абзацем, карточки с кнопкой «Толығырақ», форма заявки прямо здесь (не
  уводим человека на «Байланыс») и «Біздің клиенттер» — доверие перед
  тем, как человек уйдёт со страницы.

  @param  \Illuminate\Database\Eloquent\Collection<int, \App\Models\ServiceCategory>  $categories
  @param  \App\Models\ServiceCategory|null  $current
  @param  \Illuminate\Database\Eloquent\Collection<int, \App\Models\Service>  $services
  @param  array<string, string>  $formServices  Lead::SERVICES — чипы формы
  @param  array<string, string>  $budgets  Lead::BUDGETS
  @param  \Illuminate\Database\Eloquent\Collection<int, \App\Models\Project>  $clients
--}}
@extends('layouts.app')

@php
  $heading = $current ? $current->t('name') : __('site.service_pages.heading');
  $lead = ($current?->t('description')) ?: __('site.service_pages.intro');
@endphp

@section('title', ($current ? $current->t('name') : __('site.service_pages.title')).' — Sait.kz')
@section('description', $current ? \Illuminate\Support\Str::limit($lead, 160) : __('site.service_pages.description'))

@section('content')
  <section class="section page-top">
    <div class="shell">
      @include('partials.breadcrumbs', ['items' => $current
          ? [[__('site.nav.services'), lroute('services.index')], [$current->t('name')]]
          : [[__('site.nav.services')]]])

      <div class="head">
        <p class="meta">{{ __('site.nav.services') }}</p>
        <div>
          <h1 class="page-title">{{ $heading }}</h1>
          <p class="head-lead">{{ $lead }}</p>
          <div class="hero-cta">
            <a href="#contacts" class="btn btn-primary">{{ __('site.service_pages.order') }}</a>
            <a href="{{ lroute('prices.index') }}" class="btn btn-secondary">{{ __('site.service_pages.prices_link') }}</a>
          </div>
        </div>
      </div>

      @if ($categories->isNotEmpty())
        @include('partials.filter-chips', [
            'label' => __('site.nav.services'),
            'chips' => [
                ['label' => __('site.service_pages.all'), 'url' => lroute('services.index'), 'active' => $current === null],
                ...$categories->map(fn ($category) => [
                    'label' => $category->t('name'),
                    'url' => lroute('services.category', $category),
                    'active' => $current?->is($category) ?? false,
                ])->all(),
            ],
        ])
      @endif

      @if ($services->isEmpty())
        <p class="head-lead">{{ __('site.service_pages.empty') }}</p>
      @else
        @include('services._grid', ['services' => $services])
      @endif
    </div>
  </section>

  <section class="section" id="contacts">
    <div class="shell">
      <div class="head reveal">
        <p class="meta">{{ __('site.service_pages.order') }}</p>
        <div>
          <h2>{{ __('site.service_pages.form_title') }}</h2>
          <p class="head-lead">{{ __('site.service_pages.form_lead') }}</p>
        </div>
      </div>

      <div class="contact-grid">
        <div class="reveal">
          @include('partials.contact-list')
        </div>

        @include('partials.lead-form', ['services' => $formServices, 'budgets' => $budgets, 'service' => null])
      </div>
    </div>
  </section>

  @if ($clients->isNotEmpty())
    <section class="section">
      <div class="shell">
        <div class="head reveal">
          <p class="meta">{{ __('site.nav.works') }}</p>
          <div>
            <h2>{{ __('site.service_pages.clients_title') }}</h2>
            <p class="head-lead">{{ __('site.service_pages.clients_lead') }}</p>
          </div>
        </div>

        {{-- Клиенты — карточками со скриншотом их сайта: логотипов у нас нет,
             а живой сайт убеждает лучше логотипа. --}}
        <ul class="client-tiles">
          @foreach ($clients as $client)
            <li class="reveal">
              <a class="client-tile" href="{{ $client->url ?: lroute('portfolio.index') }}" @if ($client->url) target="_blank" rel="noopener" @endif>
                <figure><img src="{{ $client->imageUrl() }}" alt="" loading="lazy" width="480" height="300"></figure>
                <b>{{ $client->t('title') }}</b>
                @if ($client->t('tag'))
                  <span>{{ $client->t('tag') }}</span>
                @endif
              </a>
            </li>
          @endforeach
        </ul>

        <p class="section-more reveal">
          <a href="{{ lroute('portfolio.index') }}" class="link-arrow">{{ __('site.service_pages.clients_all') }}</a>
        </p>
      </div>
    </section>
  @endif
@endsection
