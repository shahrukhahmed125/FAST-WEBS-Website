@extends('layouts.app')

@section('body_class', 'page-contact')

@section('content')
@php($c = $page->content ?? [])
<main id="main">

  <section class="page-hero thanks" aria-labelledby="page-title">
    <div class="page-hero__bg" aria-hidden="true">
      <div class="hero__beam hero__beam--a" data-parallax="-0.12"></div>
      <div class="page-hero__mark" data-parallax="-0.18"><svg viewBox="0 0 500 500"><use href="#fw-mark"/></svg></div>
    </div>
    <div class="wrap page-hero__inner">
      <p class="thanks__icon" data-intro="1" aria-hidden="true"><svg class="ic"><use href="#i-check"/></svg></p>
      <h1 class="page-hero__title" id="page-title" data-split data-intro="2">{{ $page->hero_title }}@if($page->hero_accent)@if($page->hero_accent_break)<br>@endif <em class="lux">{{ $page->hero_accent }}</em>@endif</h1>
      <p class="lead" data-intro="3">{{ $page->hero_lead }}</p>
      <div class="page-hero__ctas" data-intro="4">
        <a class="btn btn--primary btn--lg magnetic" href="{{ route('home') }}"><span class="btn__label">Back to the home page</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow"/></svg></span></a>
        <a class="btn btn--ghost btn--lg magnetic" href="{{ route('services') }}"><span class="btn__label">Explore our services</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow"/></svg></span></a>
      </div>
    </div>
  </section>

</main>
@endsection
