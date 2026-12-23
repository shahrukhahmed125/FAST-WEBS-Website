@extends('layouts.app')

@section('content')
@php($c = $page->content ?? [])
<main id="main">

  @include('partials.page-hero', ['crumb' => 'Compare'])

  <section class="section" aria-labelledby="table-title">
    <div class="wrap">
      <header class="head" data-reveal>
        <h2 class="h2" id="table-title">{{ $c['table_title'] ?? '' }}</h2>
        @if (! empty($c['table_lead']))
        <p class="lead">{{ $c['table_lead'] }}</p>
        @endif
      </header>
      <div class="ctable" data-reveal>
        <table>
          <caption class="sr-only">A website builder compared with FAST WEBS</caption>
          <thead>
            <tr>
              <td></td>
              <th scope="col">A website builder</th>
              <th scope="col" class="ctable__us">FAST WEBS</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($c['rows'] ?? [] as $row)
            <tr>
              <th scope="row">{{ $row['topic'] ?? '' }}</th>
              <td data-label="A website builder">{{ $row['builder'] ?? '' }}</td>
              <td data-label="FAST WEBS" class="ctable__us">{{ $row['us'] ?? '' }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <section class="section fit" aria-labelledby="fit-title">
    <div class="wrap">
      <header class="head" data-reveal>
        <h2 class="h2" id="fit-title">@include('partials.heading', ['t' => $c['fit_title'] ?? '', 'a' => $c['fit_accent'] ?? null])</h2>
      </header>
      <div class="fit__grid">
        <div class="fit__cell" data-reveal>
          <h3 class="fit__title">{{ $c['builder_fit_title'] ?? '' }}</h3>
          <ul class="dashes">
            @foreach ($c['builder_fit'] ?? [] as $line)
            <li>{{ $line }}</li>
            @endforeach
          </ul>
        </div>
        <div class="bezel fit__us" data-reveal>
          <div class="bezel__core">
            <h3 class="fit__title">{{ $c['us_fit_title'] ?? '' }}</h3>
            <ul class="ticks">
              @foreach ($c['us_fit'] ?? [] as $line)
              <li><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg><span>{{ $line }}</span></li>
              @endforeach
            </ul>
            <a class="btn btn--primary" href="{{ route('contact') }}#contact-form" data-inquiry="consult"><span class="btn__label">Book a call</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow-r"/></svg></span></a>
          </div>
        </div>
      </div>
    </div>
  </section>

  @include('partials.faq')
  @include('partials.cta')

</main>
@endsection
