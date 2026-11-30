{{--
  Сетка карточек услуг: миниатюра, название, короткое описание. Вся
  карточка — одна ссылка на страницу услуги (/service/slug).

  @param  \Illuminate\Support\Collection<int, \App\Models\Service>  $services
--}}
<ul class="service-cards">
  @foreach ($services as $service)
    <li class="reveal">
      <a class="service-card" href="{{ lroute('services.show', $service) }}">
        @if ($service->thumbUrl())
          <figure class="service-card-img">
            <img src="{{ $service->thumbUrl() }}" alt="" loading="lazy" width="480" height="320">
          </figure>
        @endif
        <div class="service-card-body">
          @if ($service->relationLoaded('category') && $service->category)
            <span class="case-tag">{{ $service->category->t('name') }}</span>
          @endif
          <h3 class="service-card-title">{{ $service->t('name') }}</h3>
          @if ($service->t('description'))
            <p>{{ \Illuminate\Support\Str::limit($service->t('description'), 140) }}</p>
          @endif
          <span class="link-arrow">{{ __('site.service_pages.more') }}</span>
        </div>
      </a>
    </li>
  @endforeach
</ul>
