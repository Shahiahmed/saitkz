{{--
  Страница услуги (/service/website-development, /ru/service/...).

  Порядок: крошки → заголовок и короткое описание с кнопками → текст
  услуги → форма заявки (с заранее выбранным направлением) → похожие
  услуги из того же раздела. Каждая услуга — отдельная посадочная
  страница под свой поисковый запрос, поэтому форма прямо на ней.

  @param  \App\Models\Service  $service
  @param  \Illuminate\Database\Eloquent\Collection<int, \App\Models\Service>  $related
  @param  array<string, string>  $services
  @param  array<string, string>  $budgets
  @param  string|null  $formService
--}}
@extends('layouts.app')

@php
  $name = $service->t('name');
  $summary = $service->t('description');
  $body = $service->t('body');
  $description = $summary ?: \Illuminate\Support\Str::limit(trim(strip_tags((string) $body)), 160);

  /*
   * Разметка услуги: что это, кто оказывает, где. По ней поисковик
   * связывает страницу с организацией и городом.
   */
  $schema = array_filter([
      '@context' => 'https://schema.org',
      '@type' => 'Service',
      'name' => $name,
      'description' => \Illuminate\Support\Str::limit($description, 300),
      'image' => $service->imageUrl(),
      'url' => lroute('services.show', $service),
      'serviceType' => $service->category?->t('name'),
      'areaServed' => ['@type' => 'Country', 'name' => 'Kazakhstan'],
      'provider' => [
          '@type' => 'Organization',
          'name' => 'Sait.kz',
          'url' => lroute('home'),
          'telephone' => '+77789997179',
          'address' => [
              '@type' => 'PostalAddress',
              'addressLocality' => 'Astana',
              'addressCountry' => 'KZ',
              'streetAddress' => __('site.contacts.address'),
          ],
      ],
  ]);
@endphp

@section('title', $name.' — Sait.kz')
@section('description', \Illuminate\Support\Str::limit($description, 160))
@if ($service->imageUrl())
  @section('og_image', $service->imageUrl())
@endif

@push('head')
  <script type="application/ld+json">@json($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG)</script>
@endpush

@section('content')
  <article class="section page-top">
    <div class="shell">
      @include('partials.breadcrumbs', ['items' => array_values(array_filter([
          [__('site.nav.services'), lroute('services.index')],
          $service->category ? [$service->category->t('name'), lroute('services.category', $service->category)] : null,
          [$name],
      ]))])

      <div class="service-hero">
        <div class="service-hero-text">
          @if ($service->category)
            <p class="meta"><a href="{{ lroute('services.category', $service->category) }}">{{ $service->category->t('name') }}</a></p>
          @endif
          <h1 class="page-title">{{ $name }}</h1>
          @if ($summary)
            <p class="head-lead">{{ $summary }}</p>
          @endif
          <div class="hero-cta">
            <a href="#contacts" class="btn btn-primary">{{ __('site.service_pages.order') }}</a>
            <a href="https://wa.me/77789997179?text={{ rawurlencode(__('site.wa.text').' '.$name) }}" class="btn btn-secondary" target="_blank" rel="noopener">
              <svg class="ico" aria-hidden="true"><use href="#i-wa"></use></svg>
              {{ __('site.service_pages.consult') }}
            </a>
          </div>
        </div>
        @if ($service->imageUrl())
          <figure class="service-hero-img">
            <img src="{{ $service->imageUrl() }}" alt="{{ $name }}" width="960" height="640">
          </figure>
        @endif
      </div>

      @if (filled($body))
        {{-- Текст услуги — HTML из RichEditor админки, через санитайзер
             Filament, как и статьи блога. --}}
        <div class="article">
          <div class="prose">{!! \Filament\Forms\Components\RichEditor\RichContentRenderer::make($body)
              ->fileAttachmentsDisk('public')
              ->fileAttachmentsVisibility('public')
              ->toHtml() !!}</div>
        </div>
      @endif
    </div>
  </article>

  <section class="section" id="contacts">
    <div class="shell">
      <div class="head reveal">
        <p class="meta">{{ __('site.service_pages.order') }}</p>
        <div>
          <h2>{{ __('site.contacts.title') }}</h2>
          <p class="head-lead">{{ __('site.service_pages.pitch') }}</p>
        </div>
      </div>

      <div class="contact-grid">
        <div class="reveal">
          @include('partials.contact-list')
        </div>

        @include('partials.lead-form', ['services' => $services, 'budgets' => $budgets, 'service' => $formService])
      </div>
    </div>
  </section>

  @if ($related->isNotEmpty())
    <section class="section">
      <div class="shell">
        <div class="head reveal">
          <p class="meta">{{ __('site.nav.services') }}</p>
          <div>
            <h2>{{ __('site.service_pages.related') }}</h2>
          </div>
        </div>

        @include('services._grid', ['services' => $related])
      </div>
    </section>
  @endif
@endsection
