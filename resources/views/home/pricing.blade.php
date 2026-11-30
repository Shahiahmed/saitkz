{{-- ==================================================================
     Сайты, цены и калькулятор — один блок
     ------------------------------------------------------------------
     Плитки тарифов и есть первый шаг калькулятора: клик по плитке
     выбирает тип, и сумма ниже пересчитывается.

     Тарифы и доп. функции берутся из админки (разделы «Тарифы» и
     «Доп. функции»). data-id нужен серверу: в заявку уходят только id,
     а сумму сервер считает сам по ценам из базы.
     ================================================================== --}}
<section class="section" id="pricing">
  <div class="shell">
    <div class="head reveal">
      <p class="meta">Бағалар</p>
      <div>
        <h2>Қандай сайт керек?</h2>
        <p class="head-lead">
          Сайт түрін таңдап, қажет функцияларды белгілеңіз — бағдарлы
          сома мен мерзім бірден есептеледі.
        </p>
      </div>
    </div>

    <p class="step-line reveal"><span class="step-badge">1-қадам</span> Сайт түрін таңдаңыз</p>

    <ol class="tiers">
      @foreach ($siteTypes as $siteType)
        <li @class(['tier', 'reveal', 'is-selected' => $loop->first])>
          <div class="tier-top"><span class="num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><span class="tier-term">{{ $siteType->days }} күннен</span></div>
          <h3>{{ $siteType->name }}</h3>
          <p>{{ $siteType->description }}</p>
          <div class="tier-foot">
            <p class="price">{{ number_format($siteType->price, 0, '', ' ') }} ₸ <span>бастап</span></p>
            <button type="button" class="tier-pick" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" data-id="{{ $siteType->id }}" data-type="{{ $siteType->name }}" data-price="{{ $siteType->price }}" data-days="{{ $siteType->days }}">
              <span class="sr">{{ $siteType->name }}: </span><span class="pick-off">Таңдау</span><span class="pick-on"><svg class="ico" aria-hidden="true"><use href="#i-check"></use></svg>Таңдалды</span>
            </button>
          </div>
        </li>
      @endforeach
    </ol>

    <p class="tiers-note reveal">
      Google және Yandex-те жылжыту — <b>60 000 ₸</b> бастап, кез келген сайтқа қосылады.
    </p>

    {{-- ================================================================
         Калькулятор: шаги 2–3 и итог
         ================================================================ --}}
    @php($firstType = $siteTypes->first())
    <div class="calculator-box reveal" id="calculator">
      <div class="calc-layout">
        <div class="calc-main">
          @if ($addons->isNotEmpty())
            <div class="calc-step">
              <p class="step-line"><span class="step-badge">2-қадам</span> Қосымша функциялар</p>
              <div class="calc-features-list" id="calc-features">
                @foreach ($addons as $addon)
                  <label class="calc-feature">
                    <input type="checkbox" data-id="{{ $addon->id }}" data-name="{{ $addon->name }}" data-price="{{ $addon->price }}" data-days="{{ $addon->days }}">
                    <span class="feature-box"><svg class="ico" aria-hidden="true"><use href="#i-check"></use></svg></span>
                    <span class="feature-name">{{ $addon->name }}@if ($addon->hint) <small>{{ $addon->hint }}</small>@endif</span>
                    <span class="feature-price">+{{ number_format($addon->price, 0, '', ' ') }} ₸</span>
                  </label>
                @endforeach
              </div>
            </div>
          @endif

          <div class="calc-step">
            <p class="step-line"><span class="step-badge">{{ $addons->isNotEmpty() ? 3 : 2 }}-қадам</span> Орындалу қарқыны</p>
            <div class="calc-speeds" id="calc-speeds">
              <label class="calc-speed-item is-checked">
                <input type="radio" name="calc-speed" value="1" data-speed-title="Стандартты" checked>
                <span class="speed-radio"></span>
                <span class="speed-info">
                  <strong>Стандартты</strong>
                  <small>Әр кезеңді тестілеумен</small>
                </span>
              </label>
              <label class="calc-speed-item">
                <input type="radio" name="calc-speed" value="1.3" data-speed-title="Шұғыл (Экспресс)">
                <span class="speed-radio"></span>
                <span class="speed-info">
                  <strong><svg class="ico" aria-hidden="true"><use href="#i-bolt"></use></svg>Шұғыл</strong>
                  <small>Мерзім 2 есе қысқа, +30% баға</small>
                </span>
              </label>
            </div>
          </div>
        </div>

        <aside class="calc-result-panel" aria-live="polite">
          <div class="result-sticky-card">
            <p class="meta">Есептеу нәтижесі</p>

            {{-- Стартовые значения — для первого тарифа; дальше их
                 пересчитывает app.js. --}}
            <div class="result-sum" id="calc-total-sum">{{ $firstType ? number_format((int) ceil($firstType->price / 5000) * 5000, 0, '', ' ') : 0 }} ₸</div>
            <p class="result-time">Мерзімі: <b id="calc-total-days">~{{ $firstType?->days ?? 0 }} күн</b></p>

            <ul class="details-list" id="calc-breakdown">
              @if ($firstType)
                <li>{{ $firstType->name }}</li>
              @endif
            </ul>

            <div class="result-buttons">
              <a href="https://wa.me/77789997179" class="btn btn-primary" id="calc-wa-link" target="_blank" rel="noopener">
                <svg class="ico" aria-hidden="true"><use href="#i-wa"></use></svg>
                WhatsApp-қа жіберу
              </a>
              <a href="#contacts" class="btn btn-subtle" id="calc-fill-form">
                Өтінім формасына көшіру
              </a>
            </div>

            <p class="result-footnote">
              Баға алдын ала есептелген. Нақты сома техникалық тапсырмадан кейін бекітіледі.
            </p>
          </div>
        </aside>
      </div>
    </div>
  </div>
</section>
