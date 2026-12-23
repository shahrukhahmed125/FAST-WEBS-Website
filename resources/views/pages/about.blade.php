@extends('layouts.app')

@section('content')
@php($c = $page->content ?? [])
<main id="main">

  @include('partials.page-hero', ['crumb' => 'About'])

  <section class="section story" aria-labelledby="story-title">
    <div class="wrap story__grid">
      <h2 class="h2" id="story-title" data-reveal>@include('partials.heading', ['t' => $c['story_title'] ?? '', 'a' => $c['story_accent'] ?? null, 'br' => true])</h2>
      @if (! empty($c['story_text']))
      <p class="story__text" data-reveal>{{ $c['story_text'] }}</p>
      @endif
    </div>
  </section>

  <section class="section model" aria-labelledby="model-title">
    <div class="wrap">
      <header class="head" data-reveal>
        <h2 class="h2" id="model-title">{{ $c['model_title'] ?? '' }}</h2>
        @if (! empty($c['model_lead']))
        <p class="lead">{{ $c['model_lead'] }}</p>
        @endif
      </header>
      <div class="model__grid">
        @foreach ($c['model_items'] ?? [] as $i => $item)
        <article class="model__cell{{ $loop->last ? ' model__cell--wide' : '' }}" data-reveal data-spot>
          <span class="bento__icon" aria-hidden="true"><svg class="ic"><use href="#{{ ['i-user', 'i-code', 'i-users'][$i] ?? 'i-users' }}"/></svg></span>
          <h3 class="bento__title">{{ $item['title'] ?? '' }}</h3>
          <p>{{ $item['text'] ?? '' }}</p>
        </article>
        @endforeach
      </div>
    </div>
  </section>

  <section class="section promises" aria-labelledby="promise-title">
    <div class="wrap">
      <header class="head" data-reveal>
        <h2 class="h2" id="promise-title">@include('partials.heading', ['t' => $c['promise_title'] ?? '', 'a' => $c['promise_accent'] ?? null])</h2>
      </header>
      <ol class="promise__list">
        @foreach ($c['promises'] ?? [] as $promise)
        <li class="promise" data-reveal>
          <h3 class="promise__title">{{ $promise['title'] ?? '' }}</h3>
          <p>{{ $promise['text'] ?? '' }}</p>
        </li>
        @endforeach
      </ol>
    </div>
  </section>

  @include('partials.cta')

</main>
@endsection
