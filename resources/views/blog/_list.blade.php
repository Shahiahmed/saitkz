{{-- Список статей: заголовок вперёд, дата под ним мелко. Общий для
     главной и страницы /blog. --}}
<ul class="posts">
  @foreach ($posts as $post)
    <li class="reveal">
      <a href="{{ route('blog.show', $post) }}">
        <h3>{{ $post->title }}</h3>
        <time class="meta" datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('d.m.Y') }}</time>
      </a>
    </li>
  @endforeach
</ul>
