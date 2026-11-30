      {{-- ==================================================================
           Қызметтер
           ------------------------------------------------------------------
           Списком, а не карточками: шесть равновеликих плиток врали о том,
           что «мобильді қондырма» и «сайт» одного размера бизнес.

           Тексты — в lang/*/site.php (services.items), ключ строки равен
           slug раздела услуг. Поэтому каждая строка ведёт на свою страницу
           раздела (/services/website, /ru/services/design ...) — главная
           передаёт вес внутренним страницам, а не тупиковым абзацам.
           ================================================================== --}}
      <section class="section" id="services">
        <div class="shell">
          <div class="head reveal">
            <p class="meta">{{ __('site.nav.services') }}</p>
            <div>
              <h2>{{ __('site.services.title') }}</h2>
              <p class="head-lead">{{ __('site.services.lead') }}</p>
            </div>
          </div>

          <ol class="rows services">
            @foreach (__('site.services.items') as $slug => $item)
              <li class="row reveal">
                <span class="num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                <h3><a class="row-link" href="{{ lroute('services.category', $slug) }}">{{ $item['title'] }}</a></h3>
                <div>
                  <p>{{ $item['text'] }}</p>
                  <p class="tags">{{ $item['tags'] }}</p>
                </div>
              </li>
            @endforeach
          </ol>

          <p class="section-more reveal">
            <a class="link-arrow" href="{{ lroute('services.index') }}">{{ __('site.services.all') }}</a>
          </p>
        </div>
      </section>
