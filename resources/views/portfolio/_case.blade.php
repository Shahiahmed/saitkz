{{--
  Один кейс портфолио: текст слева, скриншот в «окне браузера» справа.
  Общий для главной (home/works) и страницы /portfolio, чтобы карточка
  выглядела одинаково и правилась в одном месте.

  @param  \App\Models\Project  $project
  @param  int  $number  порядковый номер в списке
--}}
<li class="case reveal">
  <span class="num">{{ str_pad($number, 2, '0', STR_PAD_LEFT) }}</span>
  <div class="case-body">
    @if ($project->t('tag'))
      <span class="case-tag">{{ $project->t('tag') }}</span>
    @endif
    <h3>{{ $project->t('title') }}</h3>
    @if ($project->t('description'))
      <p>{{ $project->t('description') }}</p>
    @endif
    @if ($project->url)
      <a class="link-arrow" href="{{ $project->url }}" target="_blank" rel="noopener">{{ $project->host() }}</a>
    @endif
  </div>
  <div class="browser-frame" data-tilt>
    <div class="browser-bar">
      <span class="dots"><i class="dot"></i><i class="dot"></i><i class="dot"></i></span>
      <span class="browser-address">{{ $project->address_label ?: ($project->host() ?: 'sait.kz') }}</span>
    </div>
    <figure @class(['shot', 'shot-center' => $project->image_centered])>
      <img src="{{ $project->imageUrl() }}" alt="{{ $project->t('image_alt') ?: $project->t('title') }}" loading="lazy" width="600" height="600">
    </figure>
  </div>
</li>
