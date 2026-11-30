{{-- ==================================================================
     Блог — четыре последние статьи, админка → «Блог».
     ================================================================== --}}
@if ($posts->isNotEmpty())
<section class="section" id="blog">
  <div class="shell">
    <div class="head reveal">
      <p class="meta">{{ __('site.nav.blog') }}</p>
      <div>
        <h2>{{ __('site.blog.title') }}</h2>
      </div>
    </div>

    @include('blog._list', ['posts' => $posts])

    <p class="posts-more reveal">
      <a class="link-arrow" href="{{ lroute('blog.index') }}">{{ __('site.blog.all') }}</a>
    </p>
  </div>
</section>
@endif
