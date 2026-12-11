@extends('layouts.app')

@section('body_class', 'page-legal')

@section('schema')
@verbatim
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Home",
      "item": "https://fastwebs.us/"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "Terms of Service",
      "item": "https://fastwebs.us/terms"
    }
  ]
}
</script>
@endverbatim
@endsection

@section('content')
@php($c = $page->content ?? [])
<main id="main">

  <section class="page-hero page-hero--compact" aria-labelledby="page-title">
    <div class="page-hero__bg" aria-hidden="true">
      <div class="page-hero__mark" data-parallax="-0.18"><svg viewBox="0 0 500 500"><use href="#fw-mark"/></svg></div>
    </div>
    <div class="wrap page-hero__inner">
      <nav class="crumbs" aria-label="Breadcrumb" data-intro="1"><ol><li><a href="{{ route('home') }}">Home</a></li><li aria-current="page">Terms of Service</li></ol></nav>
      <h1 class="page-hero__title" id="page-title" data-split data-intro="2">{{ $page->hero_title }}@if($page->hero_accent)@if($page->hero_accent_break)<br>@endif <em class="lux">{{ $page->hero_accent }}</em>@endif</h1>
      <p class="lead" data-intro="3">{{ $page->hero_lead }}</p>
    </div>
  </section>

  <section class="section legal">
    <div class="wrap legal__layout">
      <div class="legal__aside">
        <nav class="legal__toc" aria-label="On this page">
          <p class="legal__toc-title">On this page</p>
          <ol>
            @foreach ($page->tableOfContents() as $item)
            <li><a href="#{{ $item['id'] }}">{{ $item['title'] }}</a></li>
            @endforeach
          </ol>
        </nav>
      </div>

      <article class="prose">
        {!! $page->bodyWithAnchors() !!}
      </article>
    </div>
  </section>

</main>
@endsection
