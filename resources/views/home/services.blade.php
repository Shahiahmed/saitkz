      {{-- ==================================================================
           Қызметтер
           ------------------------------------------------------------------
           Сетка карточек 3×2 с иконкой направления. Был редакционный список
           строк — по референсам агентств он читался как оглавление газеты,
           а карточка с иконкой сканируется глазом за секунду.

           Тексты — в lang/*/site.php (services.items), ключ равен slug
           раздела услуг: по нему же строится ссылка (/services/website ...)
           и выбирается иконка #i-svc-{slug} из спрайта в layouts/app.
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

          <ul class="svc-grid">
            @foreach (__('site.services.items') as $slug => $item)
              <li class="reveal">
                <a class="svc-card" href="{{ lroute('services.category', $slug) }}">
                  <span class="svc-ico"><svg class="ico" aria-hidden="true"><use href="#i-svc-{{ $slug }}"></use></svg></span>
                  <h3>{{ $item['title'] }}</h3>
                  <p>{{ $item['text'] }}</p>
                  {{-- Теги приходят одной строкой через « · » — режем в пилюли. --}}
                  <ul class="svc-tags">
                    @foreach (explode(' · ', $item['tags']) as $tag)
                      <li>{{ $tag }}</li>
                    @endforeach
                  </ul>
                  <span class="svc-go" aria-hidden="true"><svg class="ico"><use href="#i-arrow"></use></svg></span>
                </a>
              </li>
            @endforeach
          </ul>

          <p class="section-more reveal">
            <a class="link-arrow" href="{{ lroute('services.index') }}">{{ __('site.services.all') }}</a>
          </p>
        </div>
      </section>
