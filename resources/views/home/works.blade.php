{{-- ==================================================================
     Портфолио
     ------------------------------------------------------------------
     Второй экран, а не шестой: студию выбирают по работам. Кейсы
     редактируются в админке → «Портфолио»; здесь только отмеченные
     «На главной» (featured), остальные — на странице /portfolio.
     ================================================================== --}}
@if ($projects->isNotEmpty())
<section class="section" id="works">
  <div class="shell">
    <div class="head reveal">
      <p class="meta">{{ __('site.nav.works') }}</p>
      <div>
        <h2>{{ __('site.works.title') }}</h2>
        <p class="head-lead">{{ __('site.works.lead') }}</p>
      </div>
    </div>

    <ol class="cases">
      @foreach ($projects as $project)
        @include('portfolio._case', ['project' => $project, 'number' => $loop->iteration])
      @endforeach
    </ol>

    <p class="section-more reveal">
      <a class="link-arrow" href="{{ lroute('portfolio.index') }}">{{ __('site.works.all') }}</a>
    </p>
  </div>
</section>
@endif
