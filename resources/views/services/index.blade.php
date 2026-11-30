{{--
  Услуги: все (/services) или раздел (/services/website). Адреса как на
  старом sait.kz — набранные за годы позиции в поиске остаются на месте.

  @param  \Illuminate\Database\Eloquent\Collection<int, \App\Models\ServiceCategory>  $categories
  @param  \App\Models\ServiceCategory|null  $current
  @param  \Illuminate\Database\Eloquent\Collection<int, \App\Models\Service>  $services
--}}
@extends('layouts.app')

@php
  $heading = $current ? $current->t('name') : __('site.service_pages.title');
  $lead = ($current?->t('description')) ?: __('site.service_pages.lead');
@endphp

@section('title', $heading.' — Sait.kz')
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

  @include('home.cta', ['ctaHref' => lroute('contacts')])
@endsection
