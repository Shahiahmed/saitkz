      {{-- ==================================================================
           Біз туралы
           ================================================================== --}}
      <section class="section" id="about">
        <div class="shell">
          <div class="head reveal">
            <p class="meta">{{ __('site.nav.about') }}</p>
            <div>
              {{-- data-words: скрипт разложит фразу на слова и будет
                   проявлять их по мере прокрутки. Без скрипта фраза видна
                   целиком. --}}
              <p class="statement" data-words>{{ __('site.about.statement') }}</p>
            </div>
          </div>

          {{-- Метрикалар мен нәтижелер лентасы --}}
          {{-- TODO(клиент): проверить цифры. Компания основана в 2006 — это уже 20 лет,
               а не «18+»; 99.8% и 250+ тоже нужно подтвердить реальными данными,
               иначе лучше убрать: непроверяемая статистика вредит доверию. --}}
          <div class="stats-ribbon reveal" id="stats-counter">
            <div class="stat-item">
              <div class="stat-num"><span data-count="18">0</span><i>+</i></div>
              <p class="stat-label">{{ __('site.about.stats.years') }}</p>
            </div>
            <div class="stat-item">
              <div class="stat-num"><span data-count="250">0</span><i>+</i></div>
              <p class="stat-label">{{ __('site.about.stats.sites') }}</p>
            </div>
            <div class="stat-item">
              <div class="stat-num"><span data-count="99.8" data-decimal="1">0</span><i>%</i></div>
              <p class="stat-label">{{ __('site.about.stats.uptime') }}</p>
            </div>
            <div class="stat-item">
              <div class="stat-num"><span data-count="24">0</span><i>/7</i></div>
              <p class="stat-label">{{ __('site.about.stats.support') }}</p>
            </div>
          </div>

          <div class="notes">
            @foreach (__('site.about.notes') as $note)
              <div class="note reveal">
                <h3>{{ $note['title'] }}</h3>
                <p>{{ $note['text'] }}</p>
              </div>
            @endforeach
          </div>
        </div>
      </section>
