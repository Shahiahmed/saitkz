{{-- ==================================================================
     Блог — четыре последние статьи, админка → «Блог».
     ================================================================== --}}
@if ($posts->isNotEmpty())
<section class="section" id="blog">
  <div class="shell">
    <div class="head reveal">
      <p class="meta">Блог</p>
      <div>
        <h2>IT саласындағы мақалалар</h2>
      </div>
    </div>

    @include('blog._list', ['posts' => $posts])

    <p class="posts-more reveal">
      <a class="link-arrow" href="{{ route('blog.index') }}">Барлық мақалалар</a>
    </p>
  </div>
</section>
@endif
