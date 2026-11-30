{{-- ==================================================================
     Байланыс + форма заявки
     ------------------------------------------------------------------
     Форма — обычный POST на /leads. app.js перехватывает submit и шлёт
     её через fetch, показывая ошибки под полями без перезагрузки. Если
     JS не загрузился, форма всё равно работает: сервер вернёт сюда же,
     с ошибками в $errors или с сообщением об успехе в сессии.
     ================================================================== --}}
@php
    $selectedService = old('service', array_key_first($services));
    $selectedBudget = old('budget', array_key_first($budgets));
@endphp
<section class="section" id="contacts">
  <div class="shell">
    <div class="head reveal">
      <p class="meta">Байланыс</p>
      <div>
        <h2>Тапсырмаңыз туралы айтыңыз</h2>
        <p class="head-lead">
          Қоңырау шалыңыз немесе өтінім қалдырыңыз — мерзімі мен құнын
          міндеттемесіз талқылаймыз.
        </p>
      </div>
    </div>

    <div class="contact-grid">
      <div class="reveal">
        <dl class="contact-list">
          <div>
            <dt>Телефон</dt>
            <dd><a href="tel:+77789997179">+7 778 999 71 79</a></dd>
          </div>
          <div>
            <dt>Пошта</dt>
            <dd><a href="mailto:info@sait.kz">info@sait.kz</a></dd>
          </div>
          <div>
            <dt>Кеңсе</dt>
            <dd>
              <a href="https://2gis.kz/nur_sultan/firm/70000001041177843" target="_blank" rel="noopener">
                Астана қ., Тәуелсіздік 43, 7 офис
              </a>
            </dd>
          </div>
          <div>
            <dt>Жұмыс уақыты</dt>
            <dd>Дс–Жм, 09:00–18:00</dd>
          </div>
          <div>
            <dt>Әлеуметтік желі</dt>
            <dd class="socials">
              <a href="https://www.facebook.com/sait.kz" target="_blank" rel="noopener">Facebook</a>
              <a href="https://www.instagram.com/sait.kz_company/" target="_blank" rel="noopener">Instagram</a>
              <a href="https://www.youtube.com/youtuberkz" target="_blank" rel="noopener">YouTube</a>
            </dd>
          </div>
        </dl>
      </div>

      <form class="form reveal" id="lead-form" method="POST" action="{{ route('leads.store') }}" novalidate>
        @csrf

        {{-- Ловушка для ботов. Человек это поле не видит и не заполняет
             (оно вне экрана и вне табуляции), а бот заполняет всё подряд. --}}
        <div class="hp" aria-hidden="true">
          <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
        </div>

        {{-- Расчёт калькулятора. Заполняет app.js по кнопке
             «Өтінім формасына көшіру»; addons[] добавляются скриптом. --}}
        <input type="hidden" name="site_type_id" id="form-calc-type" value="">
        <input type="hidden" name="express" id="form-calc-express" value="0">
        <div id="form-calc-addons" hidden></div>

        <div class="form-chips-wrap">
          <span class="chips-title">Бағытты таңдаңыз:</span>
          <div class="chips-row" id="form-service-chips">
            @foreach ($services as $value => $label)
              <button type="button" @class(['chip', 'is-selected' => $value === $selectedService]) data-val="{{ $value }}">{{ $label }}</button>
            @endforeach
          </div>
          <input type="hidden" name="service" id="form-service-input" value="{{ $selectedService }}">
        </div>

        <div class="form-chips-wrap">
          <span class="chips-title">Жоспарланған бюджет:</span>
          <div class="chips-row" id="form-budget-chips">
            @foreach ($budgets as $value => $label)
              <button type="button" @class(['chip', 'is-selected' => $value === $selectedBudget]) data-val="{{ $value }}">{{ $label }}</button>
            @endforeach
          </div>
          <input type="hidden" name="budget" id="form-budget-input" value="{{ $selectedBudget }}">
        </div>

        <div class="form-pair">
          <label @class(['field', 'is-invalid' => $errors->has('name')])>
            <span>Атыңыз</span>
            <input type="text" name="name" id="field-name" autocomplete="name" placeholder="Мысалы, Нұрлан" value="{{ old('name') }}" required maxlength="100" aria-describedby="error-name">
            <small class="field-error" id="error-name">{{ $errors->first('name') }}</small>
          </label>
          <label @class(['field', 'is-invalid' => $errors->has('phone')])>
            <span>Телефон</span>
            <input type="tel" name="phone" id="field-phone" autocomplete="tel" placeholder="+7 (700) 000 00 00" value="{{ old('phone') }}" required aria-describedby="error-phone">
            <small class="field-error" id="error-phone">{{ $errors->first('phone') }}</small>
          </label>
        </div>
        <label @class(['field', 'is-invalid' => $errors->has('email')])>
          <span>Пошта <i>(міндетті емес)</i></span>
          <input type="email" name="email" id="field-email" autocomplete="email" placeholder="client@company.kz" value="{{ old('email') }}" aria-describedby="error-email">
          <small class="field-error" id="error-email">{{ $errors->first('email') }}</small>
        </label>
        <label @class(['field', 'is-invalid' => $errors->has('task')])>
          <span>Тапсырма сипаттамасы</span>
          <textarea name="task" id="field-task" rows="3" maxlength="2000" placeholder="Жобаңыз туралы қысқаша айтып беріңіз..." aria-describedby="error-task">{{ old('task') }}</textarea>
          <small class="field-error" id="error-task">{{ $errors->first('task') }}</small>
        </label>

        <div class="form-actions">
          <button type="submit" class="btn btn-primary" id="form-submit-btn">Өтінім жіберу</button>
          <button type="button" class="btn btn-secondary" id="form-wa-btn">
            <svg class="ico" aria-hidden="true"><use href="#i-wa"></use></svg>
            WhatsApp-қа жіберу
          </button>
        </div>

        {{-- Итог отправки. role=status — скринридер прочитает его сам,
             без перевода фокуса. --}}
        <p @class(['form-status', 'is-success' => session('lead_sent'), 'is-error' => $errors->any()]) id="form-status" role="status">
          @if (session('lead_sent'))
            {{ session('lead_sent') }}
          @elseif ($errors->any())
            Өрістерді тексеріңіз.
          @endif
        </p>

        <p class="form-note">
          Деректеріңіз қауіпсіз. Менеджер 15 минут ішінде хабарласып, құнын нақтылайды.
        </p>
      </form>
    </div>
  </div>
</section>
