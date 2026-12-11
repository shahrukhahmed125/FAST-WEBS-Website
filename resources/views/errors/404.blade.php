@php($page = \App\Models\Page::forSlug('not-found'))
@extends('layouts.app')

@section('body_class', 'page-404')

@section('content')
@php($c = $page->content ?? [])
<main id="main">
  <section class="lost" aria-labelledby="lost-title">
    <div class="lost__bg" aria-hidden="true">
      <div class="hero__beam hero__beam--a"></div>
      <div class="hero__beam hero__beam--b"></div>
    </div>
    <div class="wrap lost__inner">
      <div class="lost__mark" aria-hidden="true" data-intro="1"><svg viewBox="0 0 500 500"><use href="#fw-mark"/></svg></div>
      <p class="lost__code" data-intro="1">404</p>
      <h1 class="lost__title" id="lost-title" data-split data-intro="2">{{ $page->hero_title }}@if($page->hero_accent)@if($page->hero_accent_break)<br>@endif <em class="lux">{{ $page->hero_accent }}</em>@endif</h1>
      <p class="lead" data-intro="3">{{ $page->hero_lead }}</p>
      <ul class="lost__links" data-intro="4">
        <li><a class="btn btn--primary magnetic" href="{{ route('home') }}"><span class="btn__label">Go to the home page</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow"/></svg></span></a></li>
        <li><a class="btn btn--ghost magnetic" href="{{ route('pricing') }}"><span class="btn__label">See pricing</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow"/></svg></span></a></li>
        <li><a class="btn btn--ghost magnetic" href="{{ route('contact') }}#contact-form" data-inquiry="general"><span class="btn__label">Ask us a question</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow"/></svg></span></a></li>
      </ul>
    </div>
  </section>
</main>
@endsection
