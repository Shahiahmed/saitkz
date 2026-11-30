{{--
  Страница «Байланыс» (/contacts): контакты, форма заявки и разметка
  LocalBusiness — по ней поисковик и карты знают адрес, телефон и часы.

  @param  array<string, string>  $services
  @param  array<string, string>  $budgets
--}}
@extends('layouts.app')

@php
  $business = [
      '@context' => 'https://schema.org',
      '@type' => 'ProfessionalService',
      'name' => 'Sait.kz',
      'url' => lroute('home'),
      'telephone' => '+77789997179',
      'email' => 'info@sait.kz',
      'address' => [
          '@type' => 'PostalAddress',
          'streetAddress' => __('site.contacts.address'),
          'addressLocality' => 'Astana',
          'addressCountry' => 'KZ',
      ],
      'openingHours' => 'Mo-Fr 09:00-18:00',
      'sameAs' => [
          'https://www.facebook.com/sait.kz',
          'https://www.instagram.com/sait.kz_company/',
          'https://www.youtube.com/youtuberkz',
      ],
  ];
@endphp

@section('title', __('site.contacts.page_title').' — Sait.kz')
@section('description', __('site.contacts.page_description'))

@push('head')
  <script type="application/ld+json">@json($business, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG)</script>
@endpush

@section('content')
  <section class="section page-top" id="contacts">
    <div class="shell">
      @include('partials.breadcrumbs', ['items' => [[__('site.nav.contacts')]]])

      <div class="head">
        <p class="meta">{{ __('site.nav.contacts') }}</p>
        <div>
          <h1 class="page-title">{{ __('site.contacts.title') }}</h1>
          <p class="head-lead">{{ __('site.contacts.lead') }}</p>
        </div>
      </div>

      <div class="contact-grid">
        <div class="reveal">
          @include('partials.contact-list')
          <p class="section-more">
            <a class="link-arrow" href="https://2gis.kz/nur_sultan/firm/70000001041177843" target="_blank" rel="noopener">{{ __('site.contacts.map') }}</a>
          </p>
        </div>

        @include('partials.lead-form', ['services' => $services, 'budgets' => $budgets])
      </div>
    </div>
  </section>
@endsection
