@php($page = \App\Models\Page::forSlug('not-found'))
@extends('layouts.app')

@section('body_class', 'page-404')

@section('content')
<main id="main">
  <section class="lost" aria-labelledby="lost-title">
    <img class="lost__art" src="{{ asset('assets/images/emblem.png') }}" width="500" height="500" alt="" decoding="async">
    <div class="wrap lost__inner">
      <p class="lost__code" aria-hidden="true" data-intro>404</p>
      <h1 class="lost__title" id="lost-title" data-intro>@include('partials.heading', ['t' => $page->hero_title, 'a' => $page->hero_accent, 'br' => true])</h1>
      <p class="lead" data-intro>{{ $page->hero_lead }}</p>
      <ul class="next-links" data-intro>
        <li><a class="btn btn--primary" href="{{ route('home') }}"><span class="btn__label">Go to the home page</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow-r"/></svg></span></a></li>
        <li><a class="btn btn--ghost" href="{{ route('work') }}"><span class="btn__label">See our work</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow-r"/></svg></span></a></li>
        <li><a class="btn btn--ghost" href="{{ route('pricing') }}"><span class="btn__label">See pricing</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow-r"/></svg></span></a></li>
      </ul>
    </div>
  </section>
</main>
@endsection
