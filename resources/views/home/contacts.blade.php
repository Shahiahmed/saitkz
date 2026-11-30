{{-- ==================================================================
     Байланыс + форма заявки (сама форма — partials/lead-form).
     ================================================================== --}}
<section class="section" id="contacts">
  <div class="shell">
    <div class="head reveal">
      <p class="meta">{{ __('site.nav.contacts') }}</p>
      <div>
        <h2>{{ __('site.contacts.title') }}</h2>
        <p class="head-lead">{{ __('site.contacts.lead') }}</p>
      </div>
    </div>

    <div class="contact-grid">
      <div class="reveal">
        @include('partials.contact-list')
      </div>

      @include('partials.lead-form', ['services' => $services, 'budgets' => $budgets])
    </div>
  </div>
</section>
