@extends('layouts.app')

@section('body_class', 'page-pricing')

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
          "name": "Pricing",
          "item": "https://fastwebs.us/pricing"
        }
      ]
    },
    {
      "@type": "Service",
      "name": "FAST WEBS website plan",
      "serviceType": "Website design, development, hosting and maintenance",
      "provider": {
        "@type": "Organization",
        "name": "FAST WEBS",
        "url": "https://fastwebs.us/"
      },
      "areaServed": "Worldwide",
      "offers": {
        "@type": "Offer",
        "priceCurrency": "USD",
        "price": "50",
        "priceSpecification": {
          "@type": "UnitPriceSpecification",
          "price": "50",
          "priceCurrency": "USD",
          "unitCode": "MON",
          "billingDuration": {
            "@type": "QuantitativeValue",
            "value": 1,
            "unitCode": "MON"
          }
        },
        "description": "Custom-made ultra-luxury website, complete custom backend, free WhatsApp API integration, free hosting, free SEO-optimized website content, free maintenance, unlimited pages and revisions, edits usually within 24 to 48 working hours, 100% ownership. No setup fee, no contract, cancel anytime."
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

  <section class="page-hero page-hero--member" aria-labelledby="page-title">
    <div class="page-hero__bg" aria-hidden="true">
      <div class="hero__beam hero__beam--a" data-parallax="-0.12"></div>
      <div class="hero__beam hero__beam--c" data-parallax="-0.05"></div>
      <div class="page-hero__mark" data-parallax="-0.18"><svg viewBox="0 0 500 500"><use href="#fw-mark"/></svg></div>
    </div>
    <div class="wrap page-hero__inner">
      <nav class="crumbs" aria-label="Breadcrumb" data-intro="1"><ol><li><a href="{{ route('home') }}">Home</a></li><li aria-current="page">Pricing</li></ol></nav>
      <h1 class="page-hero__title" id="page-title" data-split data-intro="2">{{ $page->hero_title }}@if($page->hero_accent)@if($page->hero_accent_break)<br>@endif <em class="lux">{{ $page->hero_accent }}</em>@endif</h1>
      <p class="lead" data-intro="3">{{ $page->hero_lead }}</p>
      <div class="page-hero__ctas" data-intro="4">
        <a class="btn btn--primary btn--lg magnetic" href="{{ route('contact') }}#contact-form" data-inquiry="pricing"><span class="btn__label">Book a free call</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-calendar"/></svg></span></a>
        <a class="btn btn--ghost btn--lg magnetic" href="{{ route('start') }}"><span class="btn__label">Send your brief</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-file"/></svg></span></a>
      </div>
      <div class="member-wrap" data-intro="3">
        <div class="member" data-member data-cursor="Flip">
          <div class="member__card">
            <div class="member__face member__face--front">
              <span class="member__foil" aria-hidden="true"></span>
              <span class="member__glare" aria-hidden="true"></span>
              <svg class="member__water" viewBox="0 0 500 500" aria-hidden="true"><use href="#fw-mark"/></svg>
              <div class="member__top"><svg class="member__mark" viewBox="0 0 500 500" aria-hidden="true"><use href="#fw-mark"/></svg><span class="member__brand">FAST WEBS</span><span class="member__tier">Member</span></div>
              <p class="member__plan">Luxury Website</p>
              <p class="member__price"><span class="member__amt">$50</span><span class="member__per">a month</span></p>
              <div class="member__foot"><span>Member since <b data-year>2026</b></span><span>No setup fee</span></div>
            </div>
            <div class="member__face member__face--back">
              <p class="member__back-title">Your membership includes</p>
              <ul class="member__list">
                <li>Custom design from scratch</li>
                <li>Complete custom backend</li>
                <li>Free hosting and maintenance</li>
                <li>SEO-optimized content</li>
                <li>WhatsApp API integration</li>
                <li>Unlimited pages and edits</li>
              </ul>
              <p class="member__sig">Cancel anytime. 100% yours.</p>
            </div>
          </div>
        </div>
        <button class="member__flip" type="button" aria-pressed="false" data-member-flip><svg class="ic" aria-hidden="true"><use href="#i-refresh"/></svg><span>Flip the card</span></button>
      </div>
    </div>
  </section>

  <!-- The plan -->
  <section class="section plan" aria-labelledby="plan-title">
    <div class="wrap plan__layout">
      <div class="plan__card-wrap">
        <h2 class="sr-only" id="plan-title">{{ $c['plan_title'] ?? '' }}</h2>
        <div class="switch plan__switch" role="tablist" aria-label="Choose a website type" data-plan-toggle>
          <button class="switch__btn" type="button" role="tab" id="plan-tab-site" aria-controls="plan-site" aria-selected="true">Website</button>
          <button class="switch__btn" type="button" role="tab" id="plan-tab-store" aria-controls="plan-store" aria-selected="false" tabindex="-1">Online store</button>
          <span class="switch__thumb" aria-hidden="true"></span>
        </div>
        <div class="price-card price-card--xl bezel" data-tilt data-reveal>
          <div class="bezel__core price-card__core">
            <span class="price-card__shine" aria-hidden="true"></span>
            <div class="plan__panel is-active" id="plan-site" role="tabpanel" aria-labelledby="plan-tab-site">
              <p class="price-card__name">Luxury Website</p>
              <p class="price"><span class="price__cur">$</span><span class="price__num">50</span><span class="price__per">/month</span></p>
              <p class="price-card__terms">Your custom website, designed, built, hosted and maintained for you.</p>
            </div>
            <div class="plan__panel" id="plan-store" role="tabpanel" aria-labelledby="plan-tab-store" hidden>
              <p class="price-card__name">Online store, up to 20 products</p>
              <p class="price"><span class="price__cur">$</span><span class="price__num">50</span><span class="price__per">/month</span></p>
              <p class="price-card__terms">Same plan, same price. Above 20 products, pricing depends on the units you sell each month.</p>
            </div>
            <ul class="plan__terms">
              <li><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg>No setup fee</li>
              <li><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg>No contract</li>
              <li><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg>Cancel anytime</li>
            </ul>
            <a class="btn btn--primary btn--block magnetic" href="{{ route('contact') }}#contact-form" data-inquiry="pricing"><span class="btn__label">Book a free call</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-calendar"/></svg></span></a>
            <p class="plan__note">Prices in US dollars. One plan for clients in every country.</p>
          </div>
        </div>
      </div>

      <div class="plan__included">
        <h2 class="h2" data-split>What your <em class="lux">$50 covers</em></h2>
        <div class="groups" data-stagger>
          <section class="group" aria-labelledby="g-design">
            <h3 class="group__title" id="g-design"><span class="group__icon"><svg class="ic" aria-hidden="true"><use href="#i-pen"/></svg></span>Design</h3>
            <ul class="group__list">
              <li>Custom-made ultra-luxury website</li>
              <li>100% unique design, built from scratch</li>
              <li>Free SEO-optimized website content</li>
              <li>Unlimited pages and revisions</li>
            </ul>
          </section>
          <section class="group" aria-labelledby="g-build">
            <h3 class="group__title" id="g-build"><span class="group__icon"><svg class="ic" aria-hidden="true"><use href="#i-code"/></svg></span>Build</h3>
            <ul class="group__list">
              <li>Complete custom website backend</li>
              <li>Free WhatsApp API integration</li>
            </ul>
          </section>
          <section class="group" aria-labelledby="g-care">
            <h3 class="group__title" id="g-care"><span class="group__icon"><svg class="ic" aria-hidden="true"><use href="#i-server"/></svg></span>Care</h3>
            <ul class="group__list">
              <li>Free hosting, forever</li>
              <li>Free maintenance, forever</li>
              <li>Edits usually done in 24&nbsp;to&nbsp;48 working hours</li>
            </ul>
          </section>
          <section class="group" aria-labelledby="g-people">
            <h3 class="group__title" id="g-people"><span class="group__icon"><svg class="ic" aria-hidden="true"><use href="#i-users"/></svg></span>People and ownership</h3>
            <ul class="group__list">
              <li>Professional development team</li>
              <li>Free consultation call before we start</li>
              <li>100% ownership, in your name</li>
              <li>Your website files on request after 6&nbsp;months</li>
            </ul>
          </section>
        </div>
      </div>
    </div>
  </section>

  <!-- Every number, up front -->
  <section class="section facts-section" aria-labelledby="facts-title">
    <div class="wrap">
      <div class="section-head">
        <h2 class="h2" id="facts-title" data-split>{{ $c['facts_title'] ?? '' }}</h2>
        <p class="lead" data-reveal>{{ $c['facts_lead'] ?? '' }}</p>
      </div>
      <dl class="facts" data-stagger>
        <div class="fact fact--hero"><dt>Monthly fee</dt><dd><span class="fact__value">$50</span><span class="fact__note">In US dollars, for every client in every country.</span></dd></div>
        <div class="fact"><dt>Setup fee</dt><dd><span class="fact__value">$0</span></dd></div>
        <div class="fact"><dt>Contract</dt><dd><span class="fact__value">None</span></dd></div>
        <div class="fact"><dt>Cancel</dt><dd><span class="fact__value">Anytime</span></dd></div>
        <div class="fact"><dt>Pages</dt><dd><span class="fact__value">Unlimited</span></dd></div>
        <div class="fact"><dt>Revisions</dt><dd><span class="fact__value">Unlimited</span></dd></div>
        <div class="fact"><dt>Edits</dt><dd><span class="fact__value">24&nbsp;to&nbsp;48&nbsp;h</span><span class="fact__note">Usually done within 24 to 48 working hours.</span></dd></div>
        <div class="fact"><dt>Hosting</dt><dd><span class="fact__value">Free</span><span class="fact__note">Included for as long as you&rsquo;re with us.</span></dd></div>
        <div class="fact"><dt>Maintenance</dt><dd><span class="fact__value">Free</span><span class="fact__note">Updates, fixes and checks handled for you.</span></dd></div>
        <div class="fact fact--wide"><dt>Online store</dt><dd><span class="fact__value">Same $50</span><span class="fact__note">Up to 20 products. Larger stores are priced by the units you sell each month.</span></dd></div>
        <div class="fact"><dt>Domain name</dt><dd><span class="fact__value">Yours</span><span class="fact__note">Bring your own, or we buy one and manage it for you.</span></dd></div>
        <div class="fact"><dt>Ownership</dt><dd><span class="fact__value">100%</span><span class="fact__note">Registered to you. Files on request after 6 months.</span></dd></div>
      </dl>
    </div>
  </section>

  <!-- Other services, each sold separately -->
  <section class="section" id="other-services" aria-labelledby="addons-title">
    <div class="wrap">
      <div class="section-head">
        <h2 class="h2" id="addons-title" data-split>{{ $c['addons_title'] ?? '' }}@if(!empty($c['addons_accent'])) <em class="lux">{{ $c['addons_accent'] }}</em>@endif</h2>
        <p class="lead" data-reveal>{{ $c['addons_lead'] ?? '' }}</p>
      </div>
      <ul class="addon-mini" data-stagger>
        @foreach ($services->where('slug', '!=', 'website') as $service)
        <li class="addon-mini__card">
          <span class="addon-mini__icon"><svg class="ic" aria-hidden="true"><use href="#{{ $service->icon }}"/></svg></span>
          <h3>{{ $service->name }}</h3>
          <p class="addon-mini__price">@if($service->price_prefix){{ $service->price_prefix }} @endif<strong>${{ $service->priceNumber() }}</strong>/{{ $service->period }}</p>
          <p>{{ $service->summary }}</p>
          <a class="link-arrow" href="{{ route('services') }}#{{ $service->slug }}"><span>Everything included</span><svg class="ic" aria-hidden="true"><use href="#i-arrow-r"/></svg></a>
        </li>
        @endforeach
      </ul>
      <a class="btn btn--ghost magnetic addon-mini__all" href="{{ route('services') }}#all-services"><span class="btn__label">See all services</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow"/></svg></span></a>
    </div>
  </section>

  <!-- What $50 replaces -->
  <section class="section stack-section" aria-labelledby="stack-title">
    <div class="wrap stack__layout">
      <div class="stack__copy">
        <h2 class="h2" id="stack-title" data-split>{{ $c['stack_title'] ?? '' }}</h2>
        <p class="lead" data-reveal>{{ $c['stack_lead'] ?? '' }}</p>
        <a class="link-arrow" href="{{ route('compare') }}" data-reveal><span>Compare the real cost</span><svg class="ic" aria-hidden="true"><use href="#i-arrow-r"/></svg></a>
      </div>
      <div class="stack" data-stack data-reveal>
        <ul class="stack__bills">
          <li style="--i:0"><svg class="ic" aria-hidden="true"><use href="#i-pen"/></svg>A web designer</li>
          <li style="--i:1"><svg class="ic" aria-hidden="true"><use href="#i-code"/></svg>A developer</li>
          <li style="--i:2"><svg class="ic" aria-hidden="true"><use href="#i-file"/></svg>A copywriter for your pages</li>
          <li style="--i:3"><svg class="ic" aria-hidden="true"><use href="#i-layers"/></svg>A premium template</li>
          <li style="--i:4"><svg class="ic" aria-hidden="true"><use href="#i-server"/></svg>A hosting plan</li>
          <li style="--i:5"><svg class="ic" aria-hidden="true"><use href="#i-cart"/></svg>Monthly app and plugin fees</li>
          <li style="--i:6"><svg class="ic" aria-hidden="true"><use href="#i-wrench"/></svg>A maintenance retainer</li>
        </ul>
        <div class="stack__one">
          <span class="stack__mark" aria-hidden="true"><svg viewBox="0 0 500 500"><use href="#fw-mark"/></svg></span>
          <span class="stack__label">FAST WEBS<small>Everything above, done for you</small></span>
          <span class="stack__price">$50<small>/month</small></span>
        </div>
      </div>
    </div>
  </section>

  <!-- Online stores -->
  <section class="section store" id="store" aria-labelledby="store-title">
    <div class="wrap store__layout">
      <div class="store__copy">
        <h2 class="h2" id="store-title" data-split>{{ $c['store_title'] ?? '' }}</h2>
        <p class="lead" data-reveal>{{ $c['store_lead'] ?? '' }}</p>
        <a class="btn btn--primary magnetic" href="{{ route('contact') }}#contact-form" data-inquiry="store"><span class="btn__label">Talk about your store</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow"/></svg></span></a>
      </div>
      <div class="store__widget bezel" data-store data-reveal>
        <div class="bezel__core store__core">
          <div class="store__head">
            <label class="store__label" for="store-range">How many products will you sell?</label>
            <output class="store__count" for="store-range" data-store-count>12</output>
          </div>
          <input class="range" id="store-range" type="range" min="1" max="60" value="12" aria-describedby="store-price">
          <div class="store__shelf" aria-hidden="true" data-store-shelf></div>
          <p class="store__price" id="store-price" aria-live="polite" data-store-price><strong>$50 a month.</strong> Everything included.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Pricing questions -->
  <section class="section faq" id="faq" aria-labelledby="faq-title">
    <div class="wrap faq__layout">
      <div class="faq__intro">
        <h2 class="h2" id="faq-title" data-split>{{ $c['faq_title'] ?? '' }}</h2>
        <p class="lead" data-reveal>{{ $c['faq_lead'] ?? '' }}</p>
        <a class="btn btn--ghost magnetic" href="{{ route('contact') }}#contact-form" data-inquiry="general"><span class="btn__label">Ask a question</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow"/></svg></span></a>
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
      <h2 class="cta-final__title" id="cta-title" data-split>{{ $c['cta_title'] ?? '' }} <em class="lux">live <span data-golive-day>in 48 hours</span>.</em></h2>
      <p class="lead" data-reveal>{{ $c['cta_lead'] ?? '' }}</p>
      <div class="cta-final__actions" data-reveal>
        <a class="btn btn--primary btn--lg magnetic" href="{{ route('contact') }}#contact-form" data-inquiry="pricing"><span class="btn__label">Book a free call</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-calendar"/></svg></span></a>
        <a class="btn btn--ghost btn--lg magnetic" href="{{ route('start') }}"><span class="btn__label">Send your brief</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-file"/></svg></span></a>
      </div>
    </div>
  </section>

</main>
@endsection
