{{-- ==================================================================
     Пікірлер — админка → «Отзывы».
     ================================================================== --}}
@if ($reviews->isNotEmpty())
<section class="section" id="reviews">
  <div class="shell">
    <div class="head reveal">
      <p class="meta">Пікірлер</p>
      <div>
        <h2>Клиенттер не дейді</h2>
      </div>
    </div>

    <div class="quotes">
      @foreach ($reviews as $review)
        <figure class="quote reveal">
          {{-- Кавычки « » рисует CSS через ::before/::after, поэтому теги
               прижаты к тексту вплотную: перевод строки после <blockquote>
               схлопнулся бы в лишний пробел внутри кавычек. --}}
          <blockquote>{{ trim($review->quote) }}</blockquote>
          <figcaption>
            @if ($review->photo)
              <img src="{{ $review->photoUrl() }}" alt="" loading="lazy" width="88" height="88">
            @endif
            <div>
              <b>{{ $review->author }}</b>
              @if ($review->role)
                <span>{{ $review->role }}</span>
              @endif
            </div>
          </figcaption>
        </figure>
      @endforeach
    </div>
  </div>
</section>
@endif
