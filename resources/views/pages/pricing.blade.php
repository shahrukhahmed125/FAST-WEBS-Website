@extends('layouts.app')

@section('content')
@php($c = $page->content ?? [])
<main id="main">

  @include('partials.page-hero', ['crumb' => 'Pricing'])

  <section class="section plan" aria-labelledby="plan-title">
    <div class="wrap">
      <header class="head" data-reveal>
        <h2 class="h2" id="plan-title">@include('partials.heading', ['t' => $c['plan_title'] ?? '', 'a' => $c['plan_accent'] ?? null])</h2>
      </header>
      <ol class="paysteps">
        @foreach ($c['pay_steps'] ?? [] as $i => $step)
        <li class="paysteps__item{{ $i === 0 ? ' is-now' : '' }}" data-reveal style="--i:{{ $i }}">
          <p class="paysteps__when">{{ $step['when'] ?? '' }}</p>
          <p class="paysteps__amount">{{ $step['amount'] ?? '' }}</p>
          <p class="paysteps__text">{{ $step['text'] ?? '' }}</p>
        </li>
        @endforeach
      </ol>
      <div class="actions actions--center" data-reveal>
        @include('partials.contact-buttons')
      </div>
    </div>
  </section>

  <section class="section incl" aria-label="What the plan includes">
    <div class="wrap incl__grid">
      <div class="bezel incl__free" data-reveal>
        <div class="bezel__core">
          <h2 class="incl__title">{{ $c['free_title'] ?? '' }}</h2>
          <ul class="ticks ticks--two">
            @foreach ($c['free_items'] ?? [] as $item)
            <li><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg><span>{{ $item }}</span></li>
            @endforeach
          </ul>
        </div>
      </div>
      <div class="incl__quoted" data-reveal>
        <h2 class="incl__title">{{ $c['quoted_title'] ?? '' }}</h2>
        <ul class="dashes">
          @foreach ($c['quoted_items'] ?? [] as $item)
          <li>{{ $item }}</li>
          @endforeach
        </ul>
        @if (! empty($c['quoted_text']))
        <p class="incl__note">{{ $c['quoted_text'] }}</p>
        @endif
      </div>
    </div>
  </section>

  <section class="section section--tight" aria-label="Refunds and payment">
    <div class="wrap duo">
      <div class="duo__cell duo__refund" data-reveal>
        <span class="duo__icon" aria-hidden="true"><svg class="ic"><use href="#i-refresh"/></svg></span>
        <h2 class="h3">@include('partials.heading', ['t' => $c['refund_title'] ?? '', 'a' => $c['refund_accent'] ?? null, 'br' => true])</h2>
        @if (! empty($c['refund_lead']))
        <p>{{ $c['refund_lead'] }}</p>
        @endif
      </div>
      <div class="duo__cell" data-reveal>
        <span class="duo__icon" aria-hidden="true"><svg class="ic"><use href="#i-lock"/></svg></span>
        <h2 class="h3">{{ $c['pay_title'] ?? '' }}</h2>
        @if (! empty($c['pay_lead']))
        <p>{{ $c['pay_lead'] }}</p>
        @endif
        <ul class="paymarks" aria-label="Accepted payment methods">
          <li>Visa</li>
          <li>Mastercard</li>
          <li>Apple Pay</li>
        </ul>
      </div>
    </div>
  </section>

  @include('partials.own')

  <section class="section services" aria-labelledby="other-title">
    <div class="wrap">
      <header class="head" data-reveal>
        <h2 class="h2" id="other-title">{{ $c['other_title'] ?? '' }}</h2>
        @if (! empty($c['other_lead']))
        <p class="lead">{{ $c['other_lead'] }}</p>
        @endif
      </header>
      @include('partials.quoted-services')
    </div>
  </section>

  @include('partials.faq')
  @include('partials.cta')

</main>
@endsection
