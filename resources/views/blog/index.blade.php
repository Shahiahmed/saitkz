@extends('layouts.app')

@section('title', 'Блог — Sait.kz')
@section('description', 'IT саласындағы мақалалар: сайт жасау, дизайн, сервер және онлайн бизнес туралы.')

@section('content')
  <section class="section page-top">
    <div class="shell">
      <div class="head">
        <p class="meta">Блог</p>
        <div>
          <h1 class="page-title">IT саласындағы мақалалар</h1>
        </div>
      </div>

      @if ($posts->isEmpty())
        <p class="head-lead">Әзірге мақала жоқ.</p>
      @else
        @include('blog._list', ['posts' => $posts])
        {{ $posts->links('blog._pagination') }}
      @endif
    </div>
  </section>
@endsection
