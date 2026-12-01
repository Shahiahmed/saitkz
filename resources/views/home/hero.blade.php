      {{-- ==================================================================
           Первый экран
           ------------------------------------------------------------------
           Две колонки, как у агентств, на которые равнялись (abc-design,
           cosmoweb, astanacreative): слева — что делаем и что нажать, справа —
           сам продукт. Раньше экран был чисто текстовым, по центру, и сайт
           студии читался как новостной: ни одной картинки до второй
           прокрутки. Теперь первое, что видит человек, — живые сайты
           клиентов в макете ноутбука и телефона.

           Скриншоты берутся из первых двух работ «На главной» (админка →
           «Портфолио»), так что макет обновляется вместе с портфолио и не
           требует отдельной картинки. Если работ нет, колонка не выводится,
           и текст просто занимает всю ширину.

           Заголовок по-прежнему называет род занятий прямо («Сайт
           жасаймыз»), выгода — в подзаголовке, три опоры — списком.
           ================================================================== --}}
      @php($heroShots = $projects->take(2)->values())
      <section class="hero" id="hero">
        <div class="shell hero-grid">
          <div class="hero-body">
            {{-- Бейдж над заголовком называет, кто мы: агентство полного
                 цикла, а не «сайтостроитель». Раньше здесь был статус
                 «Принимаем проекты · Астана & Online» с мигающей точкой —
                 он ничего не сообщал о компании, а точка «онлайн» обещала
                 мгновенный ответ. Иконка-молния без анимации. --}}
            <div class="hero-badge">
              <svg class="ico" aria-hidden="true"><use href="#i-bolt"></use></svg>
              <span>{{ __('site.hero.badge') }}</span>
            </div>

            {{-- data-split: скрипт разложит строку на слова и выдвинет их
                 снизу по очереди. Без скрипта останется обычный заголовок. --}}
            <h1 data-split>{{ __('site.hero.title') }}</h1>

            <p class="hero-lead">{{ __('site.hero.lead') }}</p>

            <ul class="hero-points">
              {{-- Пункты содержат <b>, поэтому {!! !!}: текст из наших
                   lang-файлов, не от пользователя. --}}
              @foreach (__('site.hero.points') as $point)
                <li><svg class="ico" aria-hidden="true"><use href="#i-check"></use></svg><span>{!! $point !!}</span></li>
              @endforeach
            </ul>

            <div class="hero-cta">
              <a href="#contacts" class="btn btn-primary">{{ __('site.hero.order') }}</a>
              <a href="#pricing" class="btn btn-secondary">
                <svg class="ico" aria-hidden="true"><use href="#i-calc"></use></svg>
                {{ __('site.hero.calc') }}
              </a>
            </div>
          </div>

          @if ($heroShots->isNotEmpty())
            {{-- Декоративная композиция: aria-hidden, потому что те же работы
                 ниже описаны в «Портфолио» полноценно, с подписями. --}}
            <div class="hero-visual" aria-hidden="true">
              <span class="blob blob-a"></span>
              <span class="blob blob-b"></span>

              <div class="device-laptop">
                <div class="device-screen">
                  <img src="{{ $heroShots[0]->imageUrl() }}" alt="" width="600" height="600" fetchpriority="high">
                </div>
                <div class="device-base"></div>
              </div>

              @if ($heroShots->count() > 1)
                <div class="device-phone">
                  <img src="{{ $heroShots[1]->imageUrl() }}" alt="" width="300" height="600" loading="lazy">
                </div>
              @endif

              {{-- Плашки поверх макета повторяют цифры из «Біз туралы» —
                   те же lang-ключи, чтобы не держать числа в двух местах. --}}
              <div class="float-card float-card-a">
                <b>250+</b>
                <span>{{ __('site.about.stats.sites') }}</span>
              </div>
              <div class="float-card float-card-b">
                <span class="float-ico"><svg class="ico"><use href="#i-check"></use></svg></span>
                <span>24/7 · {{ __('site.about.stats.support') }}</span>
              </div>
            </div>
          @endif
        </div>

        {{-- Клиенты — пилюлями под экраном. Текстом, а не логотипами: чужие
             логотипы разного цвета и формы превращаются в пёструю ленту. --}}
        <div class="shell hero-foot">
          <p class="meta">{{ __('site.hero.clients') }}</p>
          <ul class="clients">
            <li>National Geographic Қазақстан</li>
            <li>Қазақ үні</li>
            <li>DimashNews</li>
            <li>MYD Production</li>
            <li>Lagman-shah</li>
            <li>Argymaq</li>
          </ul>
        </div>
      </section>
