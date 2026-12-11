@extends('layouts.app')

@section('body_class', 'page-how')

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
          "name": "How It Works",
          "item": "https://fastwebs.us/how-it-works"
        }
      ]
    },
    {
      "@type": "HowTo",
      "name": "How to get a custom website live in 48 hours with FAST WEBS",
      "totalTime": "P2D",
      "estimatedCost": {
        "@type": "MonetaryAmount",
        "currency": "USD",
        "value": "50"
      },
      "step": [
        {
          "@type": "HowToStep",
          "position": 1,
          "name": "Book a free consultation call",
          "text": "Send FAST WEBS a short request to book a free call at a time that suits your time zone."
        },
        {
          "@type": "HowToStep",
          "position": 2,
          "name": "Send your brief",
          "text": "Fill in the website brief form. The 48-hour clock starts the moment FAST WEBS receives it."
        },
        {
          "@type": "HowToStep",
          "position": 3,
          "name": "Design from scratch",
          "text": "FAST WEBS designers create your layout, colors, typography and imagery for your brand."
        },
        {
          "@type": "HowToStep",
          "position": 4,
          "name": "Build every page",
          "text": "FAST WEBS developers build every page so it works on phones, tablets and desktops."
        },
        {
          "@type": "HowToStep",
          "position": 5,
          "name": "Test, polish and launch",
          "text": "The team checks every page and publishes your website on your domain within 48 hours of your brief."
        }
      ]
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
      <nav class="crumbs" aria-label="Breadcrumb" data-intro="1"><ol><li><a href="{{ route('home') }}">Home</a></li><li aria-current="page">How It Works</li></ol></nav>
      <h1 class="page-hero__title" id="page-title" data-split data-intro="2">{{ $page->hero_title }}@if($page->hero_accent)@if($page->hero_accent_break)<br>@endif <em class="lux">{{ $page->hero_accent }}</em>@endif</h1>
      <p class="lead" data-intro="3">{{ $page->hero_lead }}</p>
      <div class="page-hero__ctas" data-intro="4">
        <a class="btn btn--primary btn--lg magnetic" href="{{ route('contact') }}#contact-form" data-inquiry="consult"><span class="btn__label">Book a free call</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-calendar"/></svg></span></a>
        <a class="btn btn--ghost btn--lg magnetic" href="{{ route('start') }}"><span class="btn__label">Send your brief</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-file"/></svg></span></a>
      </div>
    </div>
  </section>

  <!-- The journey -->
  <section class="section journey" aria-labelledby="journey-title">
    <div class="wrap journey__layout">
      <div class="journey__aside">
        <div class="journey__sticky">
          <h2 class="h2" id="journey-title" data-split>{{ $c['journey_title'] ?? '' }}</h2>
          <div class="clockface" aria-hidden="true" data-journey-clock>
            <svg viewBox="0 0 200 200"><circle class="clockface__track" cx="100" cy="100" r="88"/><circle class="clockface__fill" cx="100" cy="100" r="88" pathLength="100" transform="rotate(-90 100 100)"/></svg>
            <span class="clockface__text"><span class="clockface__label" data-journey-label>Before the clock</span><span class="clockface__sub">of your 48 hours</span></span>
          </div>
        </div>
      </div>
      <ol class="journey__steps" data-journey>
        <li class="jstep" data-progress="0" data-label="Before the clock">
          <span class="jstep__dot" aria-hidden="true"></span>
          <p class="jstep__time">Before the clock</p>
          <h3 class="jstep__title">Free consultation call</h3>
          <p>Send us a short request and we book a call at a time that suits your time zone. We learn about your business, your customers and your goals, and answer every question.</p>
        </li>
        <li class="jstep" data-progress="0" data-label="Hour 0">
          <span class="jstep__dot" aria-hidden="true"></span>
          <p class="jstep__time">Hour 0</p>
          <h3 class="jstep__title">You send your brief</h3>
          <p>Our <a href="{{ route('start') }}">website brief form</a> covers your business, the pages you need, your style and your content. Your <span class="nw">48-hour</span> clock starts the moment it arrives.</p>
        </li>
        <li class="jstep" data-progress="25" data-label="Day 1">
          <span class="jstep__dot" aria-hidden="true"></span>
          <p class="jstep__time">Day 1</p>
          <h3 class="jstep__title">Design from scratch</h3>
          <p>Our designers shape your look: layout, colors, typography and imagery, all made for your brand and nobody else&rsquo;s. We write your SEO-optimized page content too.</p>
        </li>
        <li class="jstep" data-progress="60" data-label="Day 1 to 2">
          <span class="jstep__dot" aria-hidden="true"></span>
          <p class="jstep__time">Day 1 to 2</p>
          <h3 class="jstep__title">Build every page</h3>
          <p>Our developers turn the design into a fast website that looks sharp on phones, tablets and desktops.</p>
        </li>
        <li class="jstep" data-progress="85" data-label="Day 2">
          <span class="jstep__dot" aria-hidden="true"></span>
          <p class="jstep__time">Day 2</p>
          <h3 class="jstep__title">Test and polish</h3>
          <p>We check every page, link and button, and fine-tune the details before anything goes live.</p>
        </li>
        <li class="jstep" data-progress="100" data-label="Hour 48">
          <span class="jstep__dot" aria-hidden="true"></span>
          <p class="jstep__time">Hour 48</p>
          <h3 class="jstep__title">Launch</h3>
          <p>Your website goes live on your domain, ready to share with your customers.</p>
        </li>
        <li class="jstep" data-progress="100" data-label="Every month after">
          <span class="jstep__dot" aria-hidden="true"></span>
          <p class="jstep__time">Every month after</p>
          <h3 class="jstep__title">Care and edits</h3>
          <p>Hosting, maintenance and unlimited edits continue for $50 a month. Message us whenever you need a change.</p>
        </li>
      </ol>
    </div>
  </section>

  <!-- What we need -->
  <section class="section needs-section" aria-labelledby="needs-title">
    <div class="wrap">
      <div class="section-head section-head--center">
        <h2 class="h2" id="needs-title" data-split>{{ $c['needs_title'] ?? '' }}</h2>
        <p class="lead" data-reveal>{{ $c['needs_lead'] ?? '' }}</p>
      </div>
      <div class="brief-doc bezel" data-reveal>
        <div class="bezel__core brief-doc__core">
          <div class="brief-doc__head">
            <span class="brief-doc__mark" aria-hidden="true"><svg viewBox="0 0 500 500"><use href="#fw-mark"/></svg></span>
            <span><strong>Your website brief</strong><small>Checklist</small></span>
          </div>
          <ul class="needs" data-stagger>
            <li><span class="needs__tick" aria-hidden="true"><svg class="ic"><use href="#i-check"/></svg></span><span><strong>Your business details</strong>Name, what you do and who you serve.</span></li>
            <li><span class="needs__tick" aria-hidden="true"><svg class="ic"><use href="#i-check"/></svg></span><span><strong>Your logo</strong>If you have one, send it in any format.</span></li>
            <li><span class="needs__tick" aria-hidden="true"><svg class="ic"><use href="#i-check"/></svg></span><span><strong>Colors and style</strong>Your brand colors and websites you like the look of.</span></li>
            <li><span class="needs__tick" aria-hidden="true"><svg class="ic"><use href="#i-check"/></svg></span><span><strong>Your pages</strong>Every page you want, from Home to Contact. There&rsquo;s no limit.</span></li>
            <li><span class="needs__tick" aria-hidden="true"><svg class="ic"><use href="#i-check"/></svg></span><span><strong>Text and photos</strong>Send what you have. Your SEO-optimized content is included, so we write the rest.</span></li>
            <li><span class="needs__tick" aria-hidden="true"><svg class="ic"><use href="#i-check"/></svg></span><span><strong>Your domain</strong>The domain you own, or ask us to buy one for you.</span></li>
          </ul>
          <a class="btn btn--primary magnetic" href="{{ route('start') }}"><span class="btn__label">Send your brief</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-file"/></svg></span></a>
        </div>
      </div>
    </div>
  </section>

  <!-- After launch -->
  <section class="section after-section" id="after-launch" aria-labelledby="after-title">
    <div class="wrap">
      <div class="section-head">
        <h2 class="h2" id="after-title" data-split>{{ $c['after_title'] ?? '' }}@if(!empty($c['after_accent'])) <em class="lux">{{ $c['after_accent'] }}</em>@endif</h2>
        <p class="lead" data-reveal>{{ $c['after_lead'] ?? '' }}</p>
      </div>
      <ol class="flow" data-stagger>
        <li class="flow__step">
          <span class="flow__num">01</span>
          <span class="flow__icon"><svg class="ic" aria-hidden="true"><use href="#i-chat"/></svg></span>
          <h3>Send a message</h3>
          <p>WhatsApp us or email <a href="mailto:{{ $settings->email }}">{{ $settings->email }}</a> with what you&rsquo;d like changed.</p>
        </li>
        <li class="flow__step">
          <span class="flow__num">02</span>
          <span class="flow__icon"><svg class="ic" aria-hidden="true"><use href="#i-code"/></svg></span>
          <h3>We make the change</h3>
          <p>Our team updates your site. No logins, plugins or tutorials for you to deal with.</p>
        </li>
        <li class="flow__step">
          <span class="flow__num">03</span>
          <span class="flow__icon"><svg class="ic" aria-hidden="true"><use href="#i-rocket"/></svg></span>
          <h3>It goes live</h3>
          <p>Usually within 24&nbsp;to&nbsp;48 working hours. Not quite right? Revisions are unlimited.</p>
        </li>
      </ol>
    </div>
  </section>

  <!-- Domain and ownership -->
  <section class="section own-section" aria-labelledby="own-title">
    <div class="wrap">
      <div class="section-head">
        <h2 class="h2" id="own-title" data-split>{{ $c['own_title'] ?? '' }}@if(!empty($c['own_accent'])) <em class="lux">{{ $c['own_accent'] }}</em>@endif</h2>
      </div>
      <div class="own" data-stagger>
        <article class="own__card">
          <span class="own__icon"><svg class="ic" aria-hidden="true"><use href="#i-globe"/></svg></span>
          <h3>Your domain</h3>
          <p>Already own a domain? We connect your new website to it. Don&rsquo;t have one yet? We can buy it for you and manage it.</p>
        </article>
        <article class="own__card own__card--accent">
          <span class="own__icon"><svg class="ic" aria-hidden="true"><use href="#i-key"/></svg></span>
          <h3>Your files</h3>
          <p>Your website is 100% yours and registered in your name. After 6 months, you can request your full website files at any time, whether you stay with us or not.</p>
        </article>
      </div>
    </div>
  </section>

  <section class="section faq" id="faq" aria-labelledby="faq-title">
    <div class="wrap faq__layout">
      <div class="faq__intro">
        <h2 class="h2" id="faq-title" data-split>{{ $c['faq_title'] ?? '' }}</h2>
        <p class="lead" data-reveal>{{ $c['faq_lead'] ?? '' }}</p>
        <a class="btn btn--ghost magnetic" href="{{ route('contact') }}#contact-form" data-inquiry="consult"><span class="btn__label">Book a free call</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-calendar"/></svg></span></a>
      </div>
      <div class="faq__list" data-stagger>
        @include('partials.faq-list')
      </div>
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
