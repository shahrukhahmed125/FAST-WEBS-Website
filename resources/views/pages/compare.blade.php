@extends('layouts.app')

@section('body_class', 'page-compare')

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
          "name": "Compare",
          "item": "https://fastwebs.us/compare"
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
      <nav class="crumbs" aria-label="Breadcrumb" data-intro="1"><ol><li><a href="{{ route('home') }}">Home</a></li><li aria-current="page">Compare</li></ol></nav>
      <h1 class="page-hero__title" id="page-title" data-split data-intro="2">{{ $page->hero_title }}@if($page->hero_accent)@if($page->hero_accent_break)<br>@endif <em class="lux">{{ $page->hero_accent }}</em>@endif</h1>
      <p class="lead" data-intro="3">{{ $page->hero_lead }}</p>
      <div class="page-hero__ctas" data-intro="4">
        <a class="btn btn--primary btn--lg magnetic" href="#calculator"><span class="btn__label">Work out the real cost</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow"/></svg></span></a>
      </div>
    </div>
  </section>

  <!-- Calculator -->
  <section class="section calc-section" id="calculator" aria-labelledby="calc-title">
    <div class="wrap">
      <div class="section-head">
        <h2 class="h2" id="calc-title" data-split>{{ $c['calc_title'] ?? '' }}</h2>
        <p class="lead" data-reveal>{{ $c['calc_lead'] ?? '' }}</p>
      </div>

      <div class="calc bezel" data-calc data-reveal>
        <div class="bezel__core calc__core">
          <form class="calc__inputs" data-calc-form>
            <fieldset class="calc__platforms">
              <legend class="calc__legend">Compare FAST WEBS with</legend>
              <label class="calc__platform"><input type="radio" name="platform" value="29" data-name="Shopify" checked><span>Shopify</span></label>
              <label class="calc__platform"><input type="radio" name="platform" value="17" data-name="Wix"><span>Wix</span></label>
              <label class="calc__platform"><input type="radio" name="platform" value="16" data-name="Squarespace"><span>Squarespace</span></label>
              <label class="calc__platform"><input type="radio" name="platform" value="15" data-name="Webflow"><span>Webflow</span></label>
            </fieldset>

            <div class="calc__field">
              <label class="calc__label" for="calc-plan">Platform plan, per month</label>
              <div class="calc__money"><span aria-hidden="true">$</span><input id="calc-plan" type="number" min="0" max="5000" step="1" value="29" inputmode="numeric" aria-describedby="calc-plan-hint"></div>
              <p class="calc__hint" id="calc-plan-hint">Entry-level paid plan, US price billed yearly. Change it to match your plan.</p>
            </div>

            <div class="calc__field">
              <div class="calc__row"><label class="calc__label" for="calc-build">Professional design and build</label><output for="calc-build" data-out="build">$1,500</output></div>
              <input class="range" id="calc-build" type="range" min="0" max="10000" step="250" value="1500" aria-describedby="calc-build-hint">
              <p class="calc__hint" id="calc-build-hint">A one-off fee to have the site designed and built. Set it to $0 if you&rsquo;ll build it yourself.</p>
            </div>

            <div class="calc__field">
              <div class="calc__row"><label class="calc__label" for="calc-hours">Hours of changes each month</label><output for="calc-hours" data-out="hours">2 h</output></div>
              <input class="range" id="calc-hours" type="range" min="0" max="10" step="1" value="2">
            </div>

            <div class="calc__field">
              <div class="calc__row"><label class="calc__label" for="calc-rate">Hourly rate for those changes</label><output for="calc-rate" data-out="rate">$40</output></div>
              <input class="range" id="calc-rate" type="range" min="20" max="150" step="5" value="40">
            </div>

            <div class="calc__field">
              <div class="calc__row"><label class="calc__label" for="calc-apps">Apps, plugins and themes, per month</label><output for="calc-apps" data-out="apps">$0</output></div>
              <input class="range" id="calc-apps" type="range" min="0" max="100" step="5" value="0">
            </div>
          </form>

          <div class="calc__results">
            <p class="calc__caption">Your first year</p>
            <div class="calc__bars" aria-hidden="true">
              <div class="calc__bar calc__bar--them">
                <span class="calc__bar-name" data-res="name">Shopify</span>
                <span class="calc__bar-line"><i data-res="them-bar"></i></span>
                <span class="calc__bar-val" data-res="them-year">$2,808</span>
              </div>
              <div class="calc__bar calc__bar--us">
                <span class="calc__bar-name">FAST WEBS</span>
                <span class="calc__bar-line"><i data-res="us-bar"></i></span>
                <span class="calc__bar-val">$600</span>
              </div>
            </div>
            <p class="calc__verdict" aria-live="polite" data-res="verdict">With FAST WEBS you keep <strong>$2,208</strong> in your first year, and you never touch an editor.</p>
            <div class="calc__three">
              <p class="calc__caption">Over three years</p>
              <p class="calc__three-line"><span data-res="them-three">$5,424</span><span class="calc__vs">vs</span><strong>$1,800</strong></p>
            </div>
            <a class="btn btn--primary btn--block magnetic" href="{{ route('contact') }}#contact-form" data-inquiry="pricing"><span class="btn__label">Book a free call</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-calendar"/></svg></span></a>
            <p class="calc__fine">Illustration only. The design, build and hourly figures are starting estimates you can change; your own quotes may differ.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Feature table -->
  <section class="section" aria-labelledby="table-title">
    <div class="wrap">
      <div class="section-head">
        <h2 class="h2" id="table-title" data-split>{{ $c['table_title'] ?? '' }}@if(!empty($c['table_accent'])) <em class="lux">{{ $c['table_accent'] }}</em>@endif</h2>
        <p class="lead" data-reveal>{{ $c['table_lead'] ?? '' }}</p>
      </div>
      <div class="matrix-wrap" data-reveal tabindex="0" role="region" aria-label="Comparison table, scroll sideways to see every column">
        <table class="matrix matrix--full">
          <caption class="sr-only">FAST WEBS compared with Shopify, Wix, Squarespace and Webflow</caption>
          <thead>
            <tr>
              <th scope="col"><span class="sr-only">Question</span></th>
              <th scope="col" class="matrix__us">FAST WEBS</th>
              <th scope="col">Shopify</th>
              <th scope="col">Wix</th>
              <th scope="col">Squarespace</th>
              <th scope="col">Webflow</th>
            </tr>
          </thead>
          <tbody>
            <tr><th scope="row">Who designs your website?</th><td class="matrix__us matrix__text">Our team, from scratch</td><td class="matrix__text">You, from a theme</td><td class="matrix__text">You, from a template</td><td class="matrix__text">You, from a template</td><td class="matrix__text">You, or a designer you hire</td></tr>
            <tr><th scope="row">Who writes your content?</th><td class="matrix__us matrix__text">Our team, SEO-optimized</td><td class="matrix__text">You, or AI tools</td><td class="matrix__text">You, or AI tools</td><td class="matrix__text">You, or AI tools</td><td class="matrix__text">You, or AI tools</td></tr>
            <tr><th scope="row">Who builds it?</th><td class="matrix__us matrix__text">Our developers</td><td class="matrix__text">You</td><td class="matrix__text">You</td><td class="matrix__text">You</td><td class="matrix__text">You</td></tr>
            <tr><th scope="row">Who makes your edits?</th><td class="matrix__us matrix__text">Our team, usually in 24&nbsp;to&nbsp;48 working hours</td><td class="matrix__text">You</td><td class="matrix__text">You</td><td class="matrix__text">You</td><td class="matrix__text">You</td></tr>
            <tr><th scope="row">Hosting included</th><td class="matrix__us"><svg class="ic ic--yes" aria-hidden="true"><use href="#i-check"/></svg><span class="sr-only">Yes</span></td><td><svg class="ic ic--yes" aria-hidden="true"><use href="#i-check"/></svg><span class="sr-only">Yes</span></td><td><svg class="ic ic--yes" aria-hidden="true"><use href="#i-check"/></svg><span class="sr-only">Yes</span></td><td><svg class="ic ic--yes" aria-hidden="true"><use href="#i-check"/></svg><span class="sr-only">Yes</span></td><td><svg class="ic ic--yes" aria-hidden="true"><use href="#i-check"/></svg><span class="sr-only">Yes</span></td></tr>
            <tr><th scope="row">Maintenance done for you</th><td class="matrix__us"><svg class="ic ic--yes" aria-hidden="true"><use href="#i-check"/></svg><span class="sr-only">Yes</span></td><td><svg class="ic ic--no" aria-hidden="true"><use href="#i-x"/></svg><span class="sr-only">No</span></td><td><svg class="ic ic--no" aria-hidden="true"><use href="#i-x"/></svg><span class="sr-only">No</span></td><td><svg class="ic ic--no" aria-hidden="true"><use href="#i-x"/></svg><span class="sr-only">No</span></td><td><svg class="ic ic--no" aria-hidden="true"><use href="#i-x"/></svg><span class="sr-only">No</span></td></tr>
            <tr><th scope="row">Unlimited revisions by a team</th><td class="matrix__us"><svg class="ic ic--yes" aria-hidden="true"><use href="#i-check"/></svg><span class="sr-only">Yes</span></td><td><svg class="ic ic--no" aria-hidden="true"><use href="#i-x"/></svg><span class="sr-only">No</span></td><td><svg class="ic ic--no" aria-hidden="true"><use href="#i-x"/></svg><span class="sr-only">No</span></td><td><svg class="ic ic--no" aria-hidden="true"><use href="#i-x"/></svg><span class="sr-only">No</span></td><td><svg class="ic ic--no" aria-hidden="true"><use href="#i-x"/></svg><span class="sr-only">No</span></td></tr>
            <tr><th scope="row">Live in 48 hours</th><td class="matrix__us matrix__text">Yes, after your brief</td><td class="matrix__text">Up to you</td><td class="matrix__text">Up to you</td><td class="matrix__text">Up to you</td><td class="matrix__text">Up to you</td></tr>
            <tr><th scope="row">Setup fee</th><td class="matrix__us matrix__text"><strong>$0</strong></td><td class="matrix__text">$0, plus your time</td><td class="matrix__text">$0, plus your time</td><td class="matrix__text">$0, plus your time</td><td class="matrix__text">$0, plus your time</td></tr>
            <tr><th scope="row">Monthly price</th><td class="matrix__us matrix__text"><strong>$50, all in</strong></td><td class="matrix__text">From $29, software only</td><td class="matrix__text">From $17, software only</td><td class="matrix__text">From $16, software only</td><td class="matrix__text">From $15, software only</td></tr>
          </tbody>
        </table>
      </div>
      <p class="fineprint">Competitor prices are entry-level paid plans at US list prices billed yearly, as shown on each platform&rsquo;s pricing page in November 2026. Prices vary by region and billing cycle and can change; check each provider for current pricing. Shopify, Wix, Squarespace and Webflow are trademarks of their respective owners. FAST WEBS is not affiliated with them.</p>
    </div>
  </section>

  <!-- One-on-one -->
  <section class="section versus-section" aria-labelledby="versus-title">
    <div class="wrap">
      <div class="section-head">
        <h2 class="h2" id="versus-title" data-split>{{ $c['versus_title'] ?? '' }}</h2>
        <p class="lead" data-reveal>{{ $c['versus_lead'] ?? '' }}</p>
      </div>
      <div class="versus" data-stagger>
        <article class="vs-card">
          <h3 class="vs-card__name">FAST WEBS vs Shopify</h3>
          <p class="vs-card__fair"><span>Good at</span>Large catalogs and advanced selling tools.</p>
          <p class="vs-card__win"><span>With FAST WEBS</span>A custom-designed store, built and run for you, at $50 a month for up to 20 products.</p>
        </article>
        <article class="vs-card">
          <h3 class="vs-card__name">FAST WEBS vs Wix</h3>
          <p class="vs-card__fair"><span>Good at</span>Drag-and-drop editing for people who enjoy tinkering.</p>
          <p class="vs-card__win"><span>With FAST WEBS</span>No editor to learn. You send a message, our team makes the change.</p>
        </article>
        <article class="vs-card">
          <h3 class="vs-card__name">FAST WEBS vs Squarespace</h3>
          <p class="vs-card__fair"><span>Good at</span>Polished templates that look neat out of the box.</p>
          <p class="vs-card__win"><span>With FAST WEBS</span>A design made only for your business, not a template other sites share.</p>
        </article>
        <article class="vs-card">
          <h3 class="vs-card__name">FAST WEBS vs Webflow</h3>
          <p class="vs-card__fair"><span>Good at</span>Full creative control for professional designers.</p>
          <p class="vs-card__win"><span>With FAST WEBS</span>That level of custom design, without you having to be the designer.</p>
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
        <a class="btn btn--ghost btn--lg magnetic" href="{{ route('pricing') }}"><span class="btn__label">See pricing</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow"/></svg></span></a>
      </div>
    </div>
  </section>

</main>
@endsection
