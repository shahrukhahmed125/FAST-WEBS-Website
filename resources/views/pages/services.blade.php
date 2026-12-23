@extends('layouts.app')

@section('content')
@php
    $c = $page->content ?? [];
    $web = $servicesBySlug['website'] ?? null;
@endphp
<main id="main">

  @include('partials.page-hero', ['crumb' => 'Services'])

  @if ($web)
  <section class="section webservice" aria-labelledby="web-title">
    <div class="wrap webservice__grid">
      <div class="webservice__copy" data-reveal>
        <h2 class="h2" id="web-title">@include('partials.heading', ['t' => $c['website_title'] ?? $web->name, 'a' => $c['website_accent'] ?? null, 'br' => true])</h2>
        @if (! empty($c['website_lead']))
        <p class="lead">{{ $c['website_lead'] }}</p>
        @endif
        @if ($web->price !== null)
        <p class="webservice__price"><span class="price__big">{{ $web->price_prefix ?: '$' }}{{ $web->priceNumber() }}</span><span class="price__what">{{ $web->period }}</span></p>
        @endif
        <div class="actions">
          @include('partials.contact-buttons', ['inquiry' => $web->inquiry_key, 'label' => $web->button_label])
        </div>
      </div>
      <div class="bezel webservice__list" data-reveal>
        <div class="bezel__core">
          <h3 class="webservice__h">What you get</h3>
          <ul class="ticks ticks--two">
            @foreach ($web->highlights ?? [] as $item)
            <li><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg><span>{{ $item }}</span></li>
            @endforeach
          </ul>
          <a class="textlink" href="{{ route('pricing') }}">See pricing in full</a>
        </div>
      </div>
    </div>
  </section>
  @endif

  <section class="section services" aria-labelledby="quoted-title">
    <div class="wrap">
      <header class="head" data-reveal>
        <h2 class="h2" id="quoted-title">@include('partials.heading', ['t' => $c['quoted_title'] ?? '', 'a' => $c['quoted_accent'] ?? null])</h2>
        @if (! empty($c['quoted_lead']))
        <p class="lead">{{ $c['quoted_lead'] }}</p>
        @endif
      </header>
      @include('partials.quoted-services', ['full' => true])
    </div>
  </section>

  @if (! empty($c['stores_text']))
  <section class="section section--tight" aria-labelledby="stores-title">
    <div class="wrap">
      <div class="aside-note" data-reveal>
        <span class="aside-note__icon" aria-hidden="true"><svg class="ic"><use href="#i-store"/></svg></span>
        <div>
          <h2 class="aside-note__title" id="stores-title">{{ $c['stores_title'] ?? '' }}</h2>
          <p>{{ $c['stores_text'] }}</p>
        </div>
      </div>
    </div>
  </section>
  @endif

  @include('partials.faq')
  @include('partials.cta')

</main>
@endsection
