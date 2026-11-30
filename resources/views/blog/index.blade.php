{{--
  Блог: все статьи (/blogs) или рубрика (/blogs/codes). Один шаблон на
  оба случая, $current — рубрика или null.

  @param  \Illuminate\Database\Eloquent\Collection<int, \App\Models\PostCategory>  $categories
  @param  \App\Models\PostCategory|null  $current
  @param  \Illuminate\Pagination\LengthAwarePaginator  $posts
--}}
@extends('layouts.app')

@php
  $heading = $current ? $current->t('name') : __('site.blog.title');
  $pageSuffix = $posts->currentPage() > 1 ? ' — '.$posts->currentPage() : '';
@endphp

@section('title', $heading.$pageSuffix.' — '.__('site.blog.title_suffix'))
@section('description', ($current?->t('description')) ?: __('site.blog.description'))

@section('content')
  <section class="section page-top">
    <div class="shell">
      @include('partials.breadcrumbs', ['items' => $current
          ? [[__('site.nav.blog'), lroute('blog.index')], [$current->t('name')]]
          : [[__('site.nav.blog')]]])

      <div class="head">
        <p class="meta">{{ __('site.nav.blog') }}</p>
        <div>
          <h1 class="page-title">{{ $heading }}</h1>
          @if ($current?->t('description'))
            <p class="head-lead">{{ $current->t('description') }}</p>
          @endif
        </div>
      </div>

      @if ($categories->isNotEmpty())
        @include('partials.filter-chips', [
            'label' => __('site.blog.rubrics'),
            'chips' => [
                ['label' => __('site.blog.all_short'), 'url' => lroute('blog.index'), 'active' => $current === null],
                ...$categories->map(fn ($category) => [
                    'label' => $category->t('name'),
                    'url' => lroute('blog.category', $category),
                    'active' => $current?->is($category) ?? false,
                ])->all(),
            ],
        ])
      @endif

      @if ($posts->isEmpty())
        <p class="head-lead">{{ __('site.blog.empty') }}</p>
      @else
        @include('blog._list', ['posts' => $posts])
        {{ $posts->links('blog._pagination') }}
      @endif
    </div>
  </section>
@endsection
