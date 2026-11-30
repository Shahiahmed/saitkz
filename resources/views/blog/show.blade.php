@extends('layouts.app')

@section('title', $post->title.' — Sait.kz блогы')
@section('description', $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags((string) $post->body), 160))

@push('head')
  <meta property="og:type" content="article">
  <meta property="og:title" content="{{ $post->title }}">
  @if ($post->cover)
    <meta property="og:image" content="{{ $post->coverUrl() }}">
  @endif
@endpush

@section('content')
  <article class="section page-top">
    <div class="shell">
      <div class="head">
        <p class="meta"><a href="{{ route('blog.index') }}">Блог</a></p>
        <div>
          <h1 class="page-title">{{ $post->title }}</h1>
          <time class="meta" datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('d.m.Y') }}</time>
        </div>
      </div>

      <div class="article">
        @if ($post->cover)
          <img class="article-cover" src="{{ $post->coverUrl() }}" alt="" width="1600" height="900">
        @endif

        @if (filled($post->body))
          {{-- HTML из RichEditor админки. Рендерим через RichContentRenderer
               Filament: он подставляет ссылки на вложенные картинки и
               санитизирует HTML (вырезает <script>, on*-обработчики,
               javascript:-ссылки), даже если пишут его только сотрудники. --}}
          <div class="prose">{!! \Filament\Forms\Components\RichEditor\RichContentRenderer::make($post->body)
              ->fileAttachmentsDisk('public')
              ->fileAttachmentsVisibility('public')
              ->toHtml() !!}</div>
        @else
          <p class="head-lead">{{ $post->excerpt }}</p>
        @endif
      </div>

      @if ($more->isNotEmpty())
        <div class="head article-more">
          <p class="meta">Тағы оқыңыз</p>
          <div></div>
        </div>
        @include('blog._list', ['posts' => $more])
      @endif
    </div>
  </article>
@endsection
