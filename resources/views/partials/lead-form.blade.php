{{--
  Форма заявки. Одна и та же на главной, на странице «Байланыс» и на
  странице каждой услуги — правится в одном месте.

  Форма — обычный POST на /leads. app.js перехватывает submit и шлёт её
  через fetch, показывая ошибки под полями без перезагрузки. Если JS не
  загрузился, форма всё равно работает: сервер вернёт на ту же страницу
  с ошибками в $errors или с сообщением об успехе в сессии.

  Значения чипов (service, budget) — казахские ключи Lead::SERVICES и
  Lead::BUDGETS: так в базе и в админке они одинаковые на любом языке.
  Подпись на кнопке — перевод из lang/*/site.php (form.services / budgets).

  @param  array<string, string>  $services  Lead::SERVICES
  @param  array<string, string>  $budgets  Lead::BUDGETS
  @param  string|null  $service  предвыбранный чип услуги (страница услуги)
--}}
@php
  $serviceLabels = __('site.form.services');
  $budgetLabels = __('site.form.budgets');
  $selectedService = old('service', $service ?? array_key_first($services));
  $selectedBudget = old('budget', array_key_first($budgets));
@endphp
<form class="form reveal" id="lead-form" method="POST" action="{{ route('leads.store') }}" novalidate>
  @csrf

  {{-- Язык и страница, с которой пришла заявка. Язык нужен серверу, чтобы
       ответить сообщениями об ошибках на языке посетителя (POST /leads
       один на все языки); страница — менеджеру, чтобы видеть, откуда
       пришёл клиент. --}}
  <input type="hidden" name="locale" value="{{ app()->getLocale() }}">
  <input type="hidden" name="page" value="{{ '/'.ltrim(request()->path(), '/') }}">

  {{-- Ловушка для ботов. Человек это поле не видит и не заполняет
       (оно вне экрана и вне табуляции), а бот заполняет всё подряд. --}}
  <div class="hp" aria-hidden="true">
    <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
  </div>

  {{-- Расчёт калькулятора. Заполняет app.js по кнопке «Өтінім формасына
       көшіру»; addons[] добавляются скриптом. --}}
  <input type="hidden" name="site_type_id" id="form-calc-type" value="">
  <input type="hidden" name="express" id="form-calc-express" value="0">
  <div id="form-calc-addons" hidden></div>

  <div class="form-chips-wrap">
    <span class="chips-title">{{ __('site.form.choose_service') }}</span>
    <div class="chips-row" id="form-service-chips">
      @foreach ($services as $value => $label)
        <button type="button" @class(['chip', 'is-selected' => $value === $selectedService]) data-val="{{ $value }}">{{ $serviceLabels[$value] ?? $label }}</button>
      @endforeach
    </div>
    <input type="hidden" name="service" id="form-service-input" value="{{ $selectedService }}">
  </div>

  <div class="form-chips-wrap">
    <span class="chips-title">{{ __('site.form.budget') }}</span>
    <div class="chips-row" id="form-budget-chips">
      @foreach ($budgets as $value => $label)
        <button type="button" @class(['chip', 'is-selected' => $value === $selectedBudget]) data-val="{{ $value }}">{{ $budgetLabels[$value] ?? $label }}</button>
      @endforeach
    </div>
    <input type="hidden" name="budget" id="form-budget-input" value="{{ $selectedBudget }}">
  </div>

  <div class="form-pair">
    <label @class(['field', 'is-invalid' => $errors->has('name')])>
      <span>{{ __('site.form.name') }}</span>
      <input type="text" name="name" id="field-name" autocomplete="name" placeholder="{{ __('site.form.name_placeholder') }}" value="{{ old('name') }}" required maxlength="100" aria-describedby="error-name">
      <small class="field-error" id="error-name">{{ $errors->first('name') }}</small>
    </label>
    <label @class(['field', 'is-invalid' => $errors->has('phone')])>
      <span>{{ __('site.form.phone') }}</span>
      <input type="tel" name="phone" id="field-phone" autocomplete="tel" placeholder="+7 (700) 000 00 00" value="{{ old('phone') }}" required aria-describedby="error-phone">
      <small class="field-error" id="error-phone">{{ $errors->first('phone') }}</small>
    </label>
  </div>
  <label @class(['field', 'is-invalid' => $errors->has('email')])>
    <span>{{ __('site.form.email') }} <i>{{ __('site.form.optional') }}</i></span>
    <input type="email" name="email" id="field-email" autocomplete="email" placeholder="client@company.kz" value="{{ old('email') }}" aria-describedby="error-email">
    <small class="field-error" id="error-email">{{ $errors->first('email') }}</small>
  </label>
  <label @class(['field', 'is-invalid' => $errors->has('task')])>
    <span>{{ __('site.form.task') }}</span>
    <textarea name="task" id="field-task" rows="3" maxlength="2000" placeholder="{{ __('site.form.task_placeholder') }}" aria-describedby="error-task">{{ old('task') }}</textarea>
    <small class="field-error" id="error-task">{{ $errors->first('task') }}</small>
  </label>

  <div class="form-actions">
    <button type="submit" class="btn btn-primary" id="form-submit-btn">{{ __('site.form.submit') }}</button>
    <button type="button" class="btn btn-secondary" id="form-wa-btn">
      <svg class="ico" aria-hidden="true"><use href="#i-wa"></use></svg>
      {{ __('site.wa.send') }}
    </button>
  </div>

  {{-- Итог отправки. role=status — скринридер прочитает его сам, без
       перевода фокуса. --}}
  <p @class(['form-status', 'is-success' => session('lead_sent'), 'is-error' => $errors->any()]) id="form-status" role="status">
    @if (session('lead_sent'))
      {{ session('lead_sent') }}
    @elseif ($errors->any())
      {{ __('site.form.check_fields') }}
    @endif
  </p>

  <p class="form-note">{{ __('site.form.note') }}</p>
</form>
