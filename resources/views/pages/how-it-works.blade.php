@extends('layouts.app')

@section('content')
@php($c = $page->content ?? [])
<main id="main">

  @include('partials.page-hero', ['crumb' => 'How it works'])

  <section class="section journey" aria-labelledby="steps-title">
    <div class="wrap">
      <header class="head" data-reveal>
        <h2 class="h2" id="steps-title">{{ $c['steps_title'] ?? '' }}</h2>
      </header>
      <ol class="journey__list" data-journey>
        @foreach ($c['steps'] ?? [] as $step)
        <li class="journey__step" data-reveal>
          <p class="journey__time">{{ $step['time'] ?? '' }}</p>
          <div class="journey__body">
            <h3 class="journey__title">{{ $step['title'] ?? '' }}</h3>
            <p>{{ $step['text'] ?? '' }}</p>
          </div>
        </li>
        @endforeach
      </ol>
      <p class="journey__eta" data-reveal>Send your brief today and you could be live by <strong data-golive>this time in two days</strong>.</p>
    </div>
  </section>

  <section class="section need" aria-labelledby="need-title">
    <div class="wrap need__grid">
      <div data-reveal>
        <h2 class="h2" id="need-title">@include('partials.heading', ['t' => $c['need_title'] ?? '', 'a' => $c['need_accent'] ?? null, 'br' => true])</h2>
        @if (! empty($c['need_lead']))
        <p class="lead">{{ $c['need_lead'] }}</p>
        @endif
        <a class="btn btn--ghost" href="{{ route('start') }}"><span class="btn__label">Start your brief</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow-r"/></svg></span></a>
      </div>
      <div class="bezel" data-reveal>
        <div class="bezel__core">
          <ul class="ticks">
            @foreach ($c['need_items'] ?? [] as $item)
            <li><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg><span>{{ $item }}</span></li>
            @endforeach
          </ul>
          @if (! empty($c['need_note']))
          <p class="note"><svg class="ic" aria-hidden="true"><use href="#i-pen"/></svg><span>{{ $c['need_note'] }}</span></p>
          @endif
        </div>
      </div>
    </div>
  </section>

  <section class="section after" aria-labelledby="after-title">
    <div class="wrap">
      <header class="head" data-reveal>
        <h2 class="h2" id="after-title">@include('partials.heading', ['t' => $c['after_title'] ?? '', 'a' => $c['after_accent'] ?? null])</h2>
        @if (! empty($c['after_lead']))
        <p class="lead">{{ $c['after_lead'] }}</p>
        @endif
      </header>
      <dl class="rows">
        @foreach ($c['after_items'] ?? [] as $item)
        <div class="rows__item" data-reveal>
          <dt>{{ $item['title'] ?? '' }}</dt>
          <dd>{{ $item['text'] ?? '' }}</dd>
        </div>
        @endforeach
      </dl>
    </div>
  </section>

  @if (! empty($c['capacity_text']))
  <section class="section section--tight" aria-labelledby="capacity-title">
    <div class="wrap">
      <div class="statement" data-reveal>
        <p class="statement__num" aria-hidden="true">2</p>
        <div>
          <h2 class="h3" id="capacity-title">{{ $c['capacity_title'] ?? '' }}</h2>
          <p>{{ $c['capacity_text'] }}</p>
        </div>
      </div>
    </div>
  </section>
  @endif

  @include('partials.faq')
  @include('partials.cta')

</main>
@endsection
