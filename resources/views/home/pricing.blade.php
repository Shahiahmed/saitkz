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
      <p class="meta">{{ __('site.nav.pricing') }}</p>
      <div>
        <h2>{{ __('site.pricing.title') }}</h2>
        <p class="head-lead">{{ __('site.pricing.lead') }}</p>
      </div>
    </div>

    <p class="step-line reveal"><span class="step-badge">{{ __('site.pricing.step', ['n' => 1]) }}</span> {{ __('site.pricing.step_type') }}</p>

    <ol class="tiers">
      @foreach ($siteTypes as $siteType)
        <li @class(['tier', 'reveal', 'is-selected' => $loop->first])>
          <div class="tier-top"><span class="num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><span class="tier-term">{{ __('site.pricing.from_days', ['days' => $siteType->days]) }}</span></div>
          <h3>{{ $siteType->t('name') }}</h3>
          <p>{{ $siteType->t('description') }}</p>
          <div class="tier-foot">
            <p class="price">{{ number_format($siteType->price, 0, '', ' ') }} ₸ <span>{{ __('site.pricing.from') }}</span></p>
            <button type="button" class="tier-pick" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" data-id="{{ $siteType->id }}" data-type="{{ $siteType->t('name') }}" data-price="{{ $siteType->price }}" data-days="{{ $siteType->days }}">
              <span class="sr">{{ $siteType->t('name') }}: </span><span class="pick-off">{{ __('site.pricing.pick') }}</span><span class="pick-on"><svg class="ico" aria-hidden="true"><use href="#i-check"></use></svg>{{ __('site.pricing.picked') }}</span>
            </button>
          </div>
        </li>
      @endforeach
    </ol>

    <p class="tiers-note reveal">{!! __('site.pricing.seo_note') !!}</p>

    {{-- ================================================================
         Калькулятор: шаги 2–3 и итог
         ================================================================ --}}
    @php($firstType = $siteTypes->first())
    <div class="calculator-box reveal" id="calculator">
      <div class="calc-layout">
        <div class="calc-main">
          @if ($addons->isNotEmpty())
            <div class="calc-step">
              <p class="step-line"><span class="step-badge">{{ __('site.pricing.step', ['n' => 2]) }}</span> {{ __('site.pricing.step_addons') }}</p>
              <div class="calc-features-list" id="calc-features">
                @foreach ($addons as $addon)
                  <label class="calc-feature">
                    <input type="checkbox" data-id="{{ $addon->id }}" data-name="{{ $addon->t('name') }}" data-price="{{ $addon->price }}" data-days="{{ $addon->days }}">
                    <span class="feature-box"><svg class="ico" aria-hidden="true"><use href="#i-check"></use></svg></span>
                    <span class="feature-name">{{ $addon->t('name') }}@if ($addon->t('hint')) <small>{{ $addon->t('hint') }}</small>@endif</span>
                    <span class="feature-price">+{{ number_format($addon->price, 0, '', ' ') }} ₸</span>
                  </label>
                @endforeach
              </div>
            </div>
          @endif

          <div class="calc-step">
            <p class="step-line"><span class="step-badge">{{ __('site.pricing.step', ['n' => $addons->isNotEmpty() ? 3 : 2]) }}</span> {{ __('site.pricing.step_speed') }}</p>
            <div class="calc-speeds" id="calc-speeds">
              <label class="calc-speed-item is-checked">
                <input type="radio" name="calc-speed" value="1" data-speed-title="{{ __('site.pricing.standard') }}" checked>
                <span class="speed-radio"></span>
                <span class="speed-info">
                  <strong>{{ __('site.pricing.standard') }}</strong>
                  <small>{{ __('site.pricing.standard_hint') }}</small>
                </span>
              </label>
              <label class="calc-speed-item">
                <input type="radio" name="calc-speed" value="1.3" data-speed-title="{{ __('site.pricing.express_title') }}">
                <span class="speed-radio"></span>
                <span class="speed-info">
                  <strong><svg class="ico" aria-hidden="true"><use href="#i-bolt"></use></svg>{{ __('site.pricing.express') }}</strong>
                  <small>{{ __('site.pricing.express_hint') }}</small>
                </span>
              </label>
            </div>
          </div>
        </div>

        <aside class="calc-result-panel" aria-live="polite">
          <div class="result-sticky-card">
            <p class="meta">{{ __('site.pricing.result') }}</p>

            {{-- Стартовые значения — для первого тарифа; дальше их
                 пересчитывает app.js. --}}
            <div class="result-sum" id="calc-total-sum">{{ $firstType ? number_format((int) ceil($firstType->price / 5000) * 5000, 0, '', ' ') : 0 }} ₸</div>
            <p class="result-time">{{ __('site.pricing.term') }} <b id="calc-total-days">~{{ __('site.js.days', ['days' => $firstType?->days ?? 0]) }}</b></p>

            <ul class="details-list" id="calc-breakdown">
              @if ($firstType)
                <li>{{ $firstType->t('name') }}</li>
              @endif
            </ul>

            <div class="result-buttons">
              <a href="https://wa.me/77789997179" class="btn btn-primary" id="calc-wa-link" target="_blank" rel="noopener">
                <svg class="ico" aria-hidden="true"><use href="#i-wa"></use></svg>
                {{ __('site.wa.send') }}
              </a>
              <a href="#contacts" class="btn btn-subtle" id="calc-fill-form">
                {{ __('site.pricing.to_form') }}
              </a>
            </div>

            <p class="result-footnote">{{ __('site.pricing.footnote') }}</p>
          </div>
        </aside>
      </div>
    </div>
  </div>
</section>
