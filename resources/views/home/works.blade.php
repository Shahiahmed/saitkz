{{-- ==================================================================
     Портфолио
     ------------------------------------------------------------------
     Второй экран, а не шестой: студию выбирают по работам. Кейсы
     редактируются в админке → «Портфолио».
     ================================================================== --}}
@if ($projects->isNotEmpty())
<section class="section" id="works">
  <div class="shell">
    <div class="head reveal">
      <p class="meta">Портфолио</p>
      <div>
        <h2>Жұмыс істеп тұрған жобалар</h2>
        <p class="head-lead">
          Ақпараттық порталдар, БАҚ сайттары және фирмалық стиль —
          тәулігіне мыңдаған оқырманы бар жобалар.
        </p>
      </div>
    </div>

    <ol class="cases">
      @foreach ($projects as $project)
        <li class="case reveal">
          <span class="num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
          <div class="case-body">
            @if ($project->tag)
              <span class="case-tag">{{ $project->tag }}</span>
            @endif
            <h3>{{ $project->title }}</h3>
            <p>{{ $project->description }}</p>
            @if ($project->url)
              <a class="link-arrow" href="{{ $project->url }}" target="_blank" rel="noopener">{{ $project->host() }}</a>
            @endif
          </div>
          <div class="browser-frame" data-tilt>
            <div class="browser-bar">
              <span class="dots"><i class="dot"></i><i class="dot"></i><i class="dot"></i></span>
              <span class="browser-address">{{ $project->address_label ?: $project->host() }}</span>
            </div>
            <figure @class(['shot', 'shot-center' => $project->image_centered])>
              <img src="{{ $project->imageUrl() }}" alt="{{ $project->image_alt ?: $project->title }}" loading="lazy" width="600" height="600">
            </figure>
          </div>
        </li>
      @endforeach
    </ol>
  </div>
</section>
@endif
