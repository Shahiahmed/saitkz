{{--
  Статья блога (/blog/slug, /ru/blog/slug ...). Текст — на языке страницы;
  если перевода нет, t() отдаёт казахский вариант.
--}}
@extends('layouts.app')

@php
  $title = $post->t('title');
  $body = $post->t('body');
  $description = $post->t('excerpt') ?: \Illuminate\Support\Str::limit(trim(strip_tags((string) $body)), 160);

  /*
   * Разметка статьи для поисковиков: дата, автор-организация, картинка.
   * По ней Google может показать дату и обложку в выдаче.
   */
  $article = array_filter([
      '@context' => 'https://schema.org',
      '@type' => 'BlogPosting',
      'headline' => $title,
      'description' => $description,
      'image' => $post->cover ? $post->coverUrl() : null,
      'datePublished' => $post->published_at->toIso8601String(),
      'dateModified' => $post->updated_at?->toIso8601String(),
      'inLanguage' => app()->getLocale(),
      'mainEntityOfPage' => lroute('blog.show', $post),
      'author' => ['@type' => 'Organization', 'name' => 'Sait.kz', 'url' => lroute('home')],
      'publisher' => ['@type' => 'Organization', 'name' => 'Sait.kz', 'url' => lroute('home')],
  ]);
@endphp

@section('title', $title.' — '.__('site.blog.title_suffix'))
@section('description', $description)
@section('og_type', 'article')
@if ($post->cover)
  @section('og_image', $post->coverUrl())
@endif

@push('head')
  <meta property="article:published_time" content="{{ $post->published_at->toIso8601String() }}">
  <script type="application/ld+json">@json($article, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG)</script>
@endpush

@section('content')
  <article class="section page-top">
    <div class="shell">
      @include('partials.breadcrumbs', ['items' => array_values(array_filter([
          [__('site.nav.blog'), lroute('blog.index')],
          $post->category ? [$post->category->t('name'), lroute('blog.category', $post->category)] : null,
          [$title],
      ]))])

      <div class="head">
        <p class="meta">
          @if ($post->category)
            <a href="{{ lroute('blog.category', $post->category) }}">{{ $post->category->t('name') }}</a>
          @else
            <a href="{{ lroute('blog.index') }}">{{ __('site.nav.blog') }}</a>
          @endif
        </p>
        <div>
          <h1 class="page-title">{{ $title }}</h1>
          <time class="meta" datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('d.m.Y') }}</time>
        </div>
      </div>

      <div class="article">
        @if ($post->cover)
          <img class="article-cover" src="{{ $post->coverUrl() }}" alt="{{ $title }}" width="1600" height="900">
        @endif

        @if (filled($body))
          {{-- HTML из RichEditor админки. Рендерим через RichContentRenderer
               Filament: он подставляет ссылки на вложенные картинки и
               санитизирует HTML (вырезает <script>, on*-обработчики,
               javascript:-ссылки), даже если пишут его только сотрудники. --}}
          <div class="prose">{!! \Filament\Forms\Components\RichEditor\RichContentRenderer::make($body)
              ->fileAttachmentsDisk('public')
              ->fileAttachmentsVisibility('public')
              ->toHtml() !!}</div>
        @else
          <p class="head-lead">{{ $post->t('excerpt') }}</p>
        @endif
      </div>

      @if ($more->isNotEmpty())
        <div class="head article-more">
          <p class="meta">{{ __('site.blog.more') }}</p>
          <div></div>
        </div>
        @include('blog._list', ['posts' => $more])
      @endif
    </div>
  </article>
@endsection
