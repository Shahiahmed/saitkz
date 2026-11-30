{{-- Список статей: заголовок вперёд, дата под ним мелко. Общий для
     главной и страниц /blogs. Рубрика показывается, только если её
     загрузили заранее (with('category')) — иначе был бы запрос на
     каждую статью. --}}
<ul class="posts">
  @foreach ($posts as $post)
    <li class="reveal">
      <a href="{{ lroute('blog.show', $post) }}">
        <h3>{{ $post->t('title') }}</h3>
        <span class="meta">
          <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('d.m.Y') }}</time>
          @if ($post->relationLoaded('category') && $post->category)
            · {{ $post->category->t('name') }}
          @endif
        </span>
      </a>
    </li>
  @endforeach
</ul>
