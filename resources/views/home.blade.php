{{--
  Главная. Порядок секций повторяет статичный прототип sait/index.html.
  Статичные секции (hero, services, about, process, cta) — обычная
  разметка; остальные собираются из данных админки.
--}}
@extends('layouts.app')

@section('content')
  @include('home.hero')
  @include('home.pricing')
  @include('home.works')
  @include('home.services')
  @include('home.about')
  @include('home.process')
  @include('home.reviews')
  @include('home.blog')
  @include('home.cta')
  @include('home.contacts')
@endsection
