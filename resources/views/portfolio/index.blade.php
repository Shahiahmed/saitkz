{{--
  Портфолио: все работы (/portfolio) или раздел (/portfolio/website,
  /portfolio/design) — адреса как на старом сайте.

  @param  string|null  $current  website | design | null
  @param  \Illuminate\Database\Eloquent\Collection<int, \App\Models\Project>  $projects
--}}
@extends('layouts.app')

@php
  $categoryLabels = __('site.portfolio_pages.categories');
  $heading = $current ? $categoryLabels[$current] : __('site.portfolio_pages.title');
@endphp

@section('title', $heading.' — Sait.kz')
@section('description', __('site.portfolio_pages.description'))

@section('content')
  <section class="section page-top">
    <div class="shell">
      @include('partials.breadcrumbs', ['items' => $current
          ? [[__('site.nav.works'), lroute('portfolio.index')], [$heading]]
          : [[__('site.nav.works')]]])

      <div class="head">
        <p class="meta">{{ __('site.nav.works') }}</p>
        <div>
          <h1 class="page-title">{{ $heading }}</h1>
          <p class="head-lead">{{ __('site.portfolio_pages.lead') }}</p>
        </div>
      </div>

      @include('partials.filter-chips', [
          'label' => __('site.nav.works'),
          'chips' => [
              ['label' => __('site.portfolio_pages.all'), 'url' => lroute('portfolio.index'), 'active' => $current === null],
              ...collect(\App\Models\Project::CATEGORIES)->map(fn (string $category) => [
                  'label' => $categoryLabels[$category],
                  'url' => lroute('portfolio.category', $category),
                  'active' => $current === $category,
              ])->all(),
          ],
      ])

      @if ($projects->isEmpty())
        <p class="head-lead">{{ __('site.portfolio_pages.empty') }}</p>
      @else
        <ol class="cases">
          @foreach ($projects as $project)
            @include('portfolio._case', ['project' => $project, 'number' => $loop->iteration])
          @endforeach
        </ol>
      @endif
    </div>
  </section>

  @include('home.cta', ['ctaHref' => lroute('contacts')])
@endsection
