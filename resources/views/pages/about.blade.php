@extends('layouts.app')

@section('body_class', 'page-about')

@section('schema')
@verbatim
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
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
          "name": "About",
          "item": "https://fastwebs.us/about"
        }
      ]
    },
    {
      "@type": "AboutPage",
      "name": "About FAST WEBS",
      "url": "https://fastwebs.us/about",
      "mainEntity": {
        "@type": "Organization",
        "name": "FAST WEBS",
        "url": "https://fastwebs.us/",
        "logo": "https://fastwebs.us/images/emblem.png",
        "email": "info@fastwebs.us",
        "slogan": "A luxury website, live in 48 hours.",
        "founder": {
          "@type": "Person",
          "name": "Faraz Wasim Khan",
          "jobTitle": "Founder"
        },
        "areaServed": [
          "US",
          "GB",
          "CA",
          "AU",
          "IE",
          "SA",
          "AE"
        ]
      }
    }
  ]
}
</script>
@endverbatim
@endsection

@section('content')
@php($c = $page->content ?? [])
<main id="main">

  <section class="page-hero" aria-labelledby="page-title">
    <div class="page-hero__bg" aria-hidden="true">
      <div class="hero__beam hero__beam--a" data-parallax="-0.12"></div>
      <div class="hero__beam hero__beam--c" data-parallax="-0.05"></div>
      <div class="page-hero__mark" data-parallax="-0.18"><svg viewBox="0 0 500 500"><use href="#fw-mark"/></svg></div>
    </div>
    <div class="wrap page-hero__inner">
      <nav class="crumbs" aria-label="Breadcrumb" data-intro="1"><ol><li><a href="{{ route('home') }}">Home</a></li><li aria-current="page">About</li></ol></nav>
      <h1 class="page-hero__title" id="page-title" data-split data-intro="2">{{ $page->hero_title }}@if($page->hero_accent)@if($page->hero_accent_break)<br>@endif <em class="lux">{{ $page->hero_accent }}</em>@endif</h1>
      <p class="lead" data-intro="3">{{ $page->hero_lead }}</p>
    </div>
  </section>

  <!-- Manifesto -->
  <section class="section manifesto" aria-labelledby="manifesto-title">
    <div class="wrap">
      <h2 class="sr-only" id="manifesto-title">{{ $c['manifesto_title'] ?? '' }}</h2>
      <p class="manifesto__text" data-scrub>Website builders handed business owners a toolbox and called it freedom. Agencies meant big quotes and long waits. We built FAST WEBS as the third option: a dedicated team that designs your website from scratch, launches it in 48 hours and stays on call, for one flat monthly fee.</p>
    </div>
  </section>

  <!-- Founder -->
  <section class="section founder" aria-labelledby="founder-title">
    <div class="wrap founder__layout">
      <figure class="monogram bezel" data-reveal>
        <div class="bezel__core monogram__core">
          <canvas class="monogram__canvas" data-monogram="FWK"></canvas>
          <span class="monogram__fallback" aria-hidden="true">FWK</span>
        </div>
        <figcaption class="sr-only">Placeholder artwork showing the initials of Faraz Wasim Khan, founder of FAST WEBS</figcaption>
      </figure>
      <div class="founder__copy">
        <h2 class="h2" id="founder-title" data-split>{{ $c['founder_title'] ?? '' }}</h2>
        <p class="lead" data-reveal>{{ $c['founder_lead'] ?? '' }}</p>
        <blockquote class="quote" data-reveal>
          <p>&ldquo;You don&rsquo;t need another tool to learn. You need a team that builds it properly and stays on call.&rdquo;</p>
        </blockquote>
        <a class="btn btn--ghost magnetic" href="{{ route('contact') }}#contact-form" data-inquiry="consult"><span class="btn__label">Book a free call</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-calendar"/></svg></span></a>
      </div>
    </div>
  </section>

  <!-- Values -->
  <section class="section values-section" aria-labelledby="values-title">
    <div class="wrap">
      <div class="section-head">
        <h2 class="h2" id="values-title" data-split>{{ $c['values_title'] ?? '' }}</h2>
      </div>
      <div class="values" data-stagger>
        <article class="value">
          <span class="value__icon"><svg class="ic" aria-hidden="true"><use href="#i-bolt"/></svg></span>
          <h3>Speed with standards</h3>
          <p>48 hours is fast, and cutting corners isn&rsquo;t how we get there. Every site is tested before it goes live.</p>
        </article>
        <article class="value">
          <span class="value__icon"><svg class="ic" aria-hidden="true"><use href="#i-pen"/></svg></span>
          <h3>Made from scratch</h3>
          <p>No templates and no themes. Every layout starts on a blank page for one business: yours.</p>
        </article>
        <article class="value">
          <span class="value__icon"><svg class="ic" aria-hidden="true"><use href="#i-shield"/></svg></span>
          <h3>Straight talk</h3>
          <p>One plan, one price and every number on our pricing page. No surprises on your bill.</p>
        </article>
        <article class="value">
          <span class="value__icon"><svg class="ic" aria-hidden="true"><use href="#i-chat"/></svg></span>
          <h3>Always on call</h3>
          <p>A real team that answers on WhatsApp and email, and keeps your site running every month.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- Studio -->
  <section class="section studio" aria-labelledby="studio-title">
    <div class="wrap">
      <div class="section-head">
        <h2 class="h2" id="studio-title" data-split>{{ $c['studio_title'] ?? '' }}@if(!empty($c['studio_accent'])) <em class="lux">{{ $c['studio_accent'] }}</em>@endif</h2>
        <p class="lead" data-reveal>{{ $c['studio_lead'] ?? '' }}</p>
      </div>
    </div>
    <div class="marquee marquee--countries" aria-label="Where our clients are">
      <div class="marquee__viewport" data-marquee>
        <div class="marquee__track">
          <ul class="marquee__row">
            <li>United States</li>
            <li>United Kingdom</li>
            <li>Canada</li>
            <li>Australia</li>
            <li>Ireland</li>
            <li>Saudi Arabia</li>
            <li>United Arab Emirates</li>
          </ul>
          <ul class="marquee__row" aria-hidden="true">
            <li>United States</li>
            <li>United Kingdom</li>
            <li>Canada</li>
            <li>Australia</li>
            <li>Ireland</li>
            <li>Saudi Arabia</li>
            <li>United Arab Emirates</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- Commitments -->
  <section class="section promises-section" aria-labelledby="promises-title">
    <div class="wrap">
      <div class="section-head">
        <h2 class="h2" id="promises-title" data-split>{{ $c['promises_title'] ?? '' }}</h2>
      </div>
      <ul class="promises" data-stagger>
        <li class="promise"><span class="promise__num"><span data-count="48">48</span></span><span class="promise__label">Hours from your brief to a live website</span></li>
        <li class="promise"><span class="promise__num">$0</span><span class="promise__label">Setup fee, ever</span></li>
        <li class="promise"><span class="promise__num"><span data-count="100" data-suffix="%">100%</span></span><span class="promise__label">Ownership, in your name</span></li>
        <li class="promise"><span class="promise__num promise__num--text">24&nbsp;to&nbsp;48</span><span class="promise__label">Working hours for a typical edit</span></li>
      </ul>
    </div>
  </section>

  <section class="cta-final" aria-labelledby="cta-title">
    <div class="cta-final__bg" aria-hidden="true">
      <div class="cta-final__rings"><i></i><i></i><i></i></div>
      <div class="cta-final__mark" data-parallax="-0.14"><svg viewBox="0 0 500 500"><use href="#fw-mark"/></svg></div>
    </div>
    <div class="wrap cta-final__inner">
      <h2 class="cta-final__title" id="cta-title" data-split>{{ $c['cta_title'] ?? '' }}@if(!empty($c['cta_accent'])) <em class="lux">{{ $c['cta_accent'] }}</em>@endif</h2>
      <p class="lead" data-reveal>{{ $c['cta_lead'] ?? '' }}</p>
      <div class="cta-final__actions" data-reveal>
        <a class="btn btn--primary btn--lg magnetic" href="{{ route('contact') }}#contact-form" data-inquiry="consult"><span class="btn__label">Book a free call</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-calendar"/></svg></span></a>
        <a class="btn btn--ghost btn--lg magnetic" href="{{ route('start') }}"><span class="btn__label">Send your brief</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-file"/></svg></span></a>
      </div>
    </div>
  </section>

</main>
@endsection
