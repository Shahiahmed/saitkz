      {{-- ==================================================================
           Жұмыс процесі
           ================================================================== --}}
      <section class="section" id="process">
        <div class="shell">
          <div class="head reveal">
            <p class="meta">{{ __('site.nav.process') }}</p>
            <div>
              <h2>{{ __('site.process.title') }}</h2>
              <p class="head-lead">{{ __('site.process.lead') }}</p>
            </div>
          </div>

          <ol class="rows steps">
            @foreach (__('site.process.steps') as $step)
              <li class="row reveal">
                <span class="num num-lg">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                <h3>{{ $step['title'] }}</h3>
                <div>
                  <p>{{ $step['text'] }}</p>
                </div>
              </li>
            @endforeach
          </ol>
        </div>
      </section>
