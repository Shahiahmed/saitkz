{{-- ==================================================================
     Пікірлер — админка → «Отзывы».
     ================================================================== --}}
@if ($reviews->isNotEmpty())
<section class="section" id="reviews">
  <div class="shell">
    <div class="head reveal">
      <p class="meta">{{ __('site.nav.reviews') }}</p>
      <div>
        <h2>{{ __('site.reviews.title') }}</h2>
      </div>
    </div>

    <div class="quotes">
      @foreach ($reviews as $review)
        <figure class="quote reveal">
          {{-- Кавычки « » рисует CSS через ::before/::after, поэтому теги
               прижаты к тексту вплотную: перевод строки после <blockquote>
               схлопнулся бы в лишний пробел внутри кавычек. --}}
          <blockquote>{{ trim($review->t('quote')) }}</blockquote>
          <figcaption>
            @if ($review->photo)
              <img src="{{ $review->photoUrl() }}" alt="" loading="lazy" width="88" height="88">
            @endif
            <div>
              <b>{{ $review->author }}</b>
              @if ($review->t('role'))
                <span>{{ $review->t('role') }}</span>
              @endif
            </div>
          </figcaption>
        </figure>
      @endforeach
    </div>
  </div>
</section>
@endif
