@extends('layouts.app')

@section('content')
@php($c = $page->content ?? [])
<main id="main">

  @include('partials.page-hero', ['crumb' => 'Our work'])

  <section class="section work" aria-label="Websites we have built">
    <div class="wrap work__grid">
      @forelse ($projects as $i => $project)
      <article class="case{{ $i === 0 ? ' case--lead' : '' }}" id="{{ \Illuminate\Support\Str::slug($project->name) }}" data-reveal>
        <div class="case__media">
          <img class="case__desk" src="{{ $project->imageUrl() }}"@if ($project->imageSrcset()) srcset="{{ $project->imageSrcset() }}" sizes="{{ $i === 0 ? '(min-width: 1024px) 820px, 92vw' : '(min-width: 1024px) 600px, 92vw' }}"@endif width="1600" height="1000" alt="Home page of the {{ $project->name }} website" {!! $i === 0 ? 'fetchpriority="high"' : 'loading="lazy"' !!} decoding="async">
          @if ($project->phoneImageUrl())
          <img class="case__phone" src="{{ $project->phoneImageUrl() }}" width="480" height="1039" alt="The {{ $project->name }} website on a phone" loading="lazy" decoding="async">
          @endif
        </div>
        <div class="case__text">
          <p class="case__meta">{{ $project->industry }}@if ($project->location) &middot; {{ $project->location }}@endif</p>
          <h2 class="case__name">{{ $project->name }}</h2>
          @if ($project->summary)
          <p>{{ $project->summary }}</p>
          @endif
          @if ($project->url)
          <a class="textlink" href="{{ $project->url }}" target="_blank" rel="noopener">Visit {{ $project->displayUrl() }}<span class="sr-only"> (opens in a new tab)</span></a>
          @endif
        </div>
      </article>
      @empty
      <p class="empty">New websites are on their way. <a class="textlink" href="{{ route('contact') }}#contact-form" data-inquiry="consult">Book a call</a> to be one of them.</p>
      @endforelse
    </div>
  </section>

  @include('partials.cta')

</main>
@endsection
