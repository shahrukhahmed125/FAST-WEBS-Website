@extends('layouts.app')

@section('body_class', 'page-home')

@section('schema')
@verbatim
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Organization",
      "@id": "https://fastwebs.us/#org",
      "name": "FAST WEBS",
      "url": "https://fastwebs.us/",
      "logo": "https://fastwebs.us/images/emblem.png",
      "email": "info@fastwebs.us",
      "description": "FAST WEBS designs custom luxury websites from scratch, live in 48 hours, with hosting, maintenance and unlimited edits included for $50 a month. Social Media Management, Search Engine Optimization and Cybersecurity are available separately for $50 a month each, and mobile apps from $500 a month.",
      "founder": {
        "@type": "Person",
        "name": "Faraz Wasim Khan"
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
    },
    {
      "@type": "WebSite",
      "@id": "https://fastwebs.us/#website",
      "url": "https://fastwebs.us/",
      "name": "FAST WEBS",
      "publisher": {
        "@id": "https://fastwebs.us/#org"
      }
    },
    {
      "@type": "Service",
      "@id": "https://fastwebs.us/#service",
      "name": "Custom website design, hosting and maintenance",
      "serviceType": "Website design and development",
      "provider": {
        "@id": "https://fastwebs.us/#org"
      },
      "areaServed": "Worldwide",
      "offers": {
        "@type": "Offer",
        "url": "https://fastwebs.us/pricing",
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
        "description": "Custom-made ultra-luxury website, complete custom backend, free WhatsApp API integration, free hosting, free SEO-optimized website content, free maintenance, unlimited pages and unlimited revisions. No setup fee, no contract, cancel anytime."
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

  <!-- Hero -->
  <section class="hero" aria-labelledby="hero-title">
    <div class="hero__bg" aria-hidden="true">
      <div class="hero__beam hero__beam--a" data-parallax="-0.12"></div>
      <div class="hero__beam hero__beam--b" data-parallax="-0.22"></div>
      <div class="hero__beam hero__beam--c" data-parallax="-0.06"></div>
      <div class="hero__haze"></div>
    </div>
    <div class="wrap hero__layout">
      <div class="hero__copy">
        <p class="pill" data-intro="1"><svg class="ic" aria-hidden="true"><use href="#i-bolt"/></svg><span>Brief us today, live by <strong data-golive>in 48 hours</strong></span></p>
        <h1 class="hero__title" id="hero-title" data-split data-intro="2">{{ $page->hero_title }}@if($page->hero_accent)@if($page->hero_accent_break)<br>@endif <em class="lux">{{ $page->hero_accent }}</em>@endif</h1>
        <p class="hero__lead" data-intro="3">{{ $page->hero_lead }}</p>
        <div class="hero__ctas" data-intro="4">
          <a class="btn btn--primary btn--lg magnetic" href="{{ route('contact') }}#contact-form" data-inquiry="consult"><span class="btn__label">Book a free call</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-calendar"/></svg></span></a>
          <a class="btn btn--ghost btn--lg magnetic" href="{{ route('how-it-works') }}"><span class="btn__label">See how it works</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow"/></svg></span></a>
        </div>
      </div>

      <div class="hero__visual">
        <div class="dial" data-dial data-intro="2" role="slider" tabindex="0" aria-label="The 48-hour build, from brief to live website" aria-valuemin="0" aria-valuemax="48" aria-valuenow="0" aria-valuetext="Hour 0: Brief received" data-cursor="Drag">
          <div class="dial__halo" data-depth="-14" aria-hidden="true"></div>
          <svg class="dial__svg" viewBox="0 0 600 600" data-depth="6" aria-hidden="true" focusable="false">
            <circle class="dial__track" cx="300" cy="300" r="262"/>
            <g class="dial__ticks" data-dial-ticks></g>
            <circle class="dial__progress" cx="300" cy="300" r="262" pathLength="100" transform="rotate(-90 300 300)"/>
            <g class="dial__labels">
              <text x="300" y="80">0</text>
              <text x="524" y="306">12</text>
              <text x="300" y="534">24</text>
              <text x="76" y="306">36</text>
            </g>
            <g class="dial__knob-arm" data-dial-arm><circle class="dial__knob" cx="300" cy="38" r="8"/></g>
          </svg>
          <div class="dial__mark" data-depth="16" aria-hidden="true">
            <svg class="mark" viewBox="0 0 500 500">
              <path class="mark__base" fill="#00418A" d="M416.8 3.5Q443.9-9.3 427.2 15.7L301.3 204.2 360 330.7Q373.5 359.7 344.6 373.3L83.2 496.5Q56.1 509.3 72.8 484.3L198.7 295.8 140 169.3Q126.5 140.3 155.4 126.7Z"/>
              <path class="mark__part" fill="url(#fwFoldT)" d="M318.1 50 322.4 48C300 75 300 135 332 158L301.3 204.2C268 175 262 85 318.1 50Z"/>
              <path class="mark__part" fill="url(#fwFoldB)" d="M181.9 450 177.6 452C200 425 200 365 168 342L198.7 295.8C232 325 238 415 181.9 450Z"/>
              <path class="mark__part" fill="url(#fwWingT)" d="M322.4 48 416.8 3.5Q443.9-9.3 427.2 15.7L332 158C300 135 300 75 322.4 48Z"/>
              <path class="mark__part" fill="url(#fwWingB)" d="M177.6 452 83.2 496.5Q56.1 509.3 72.8 484.3L168 342C200 365 200 425 177.6 452Z"/>
              <path class="mark__part mark__band" fill="url(#fwBand)" d="M155.4 126.7 318.1 50C262 85 268 175 301.3 204.2L360 330.7Q373.5 359.7 344.6 373.3L181.9 450C238 415 232 325 198.7 295.8L140 169.3Q126.5 140.3 155.4 126.7Z"/>
              <path class="mark__outline" pathLength="1" d="M416.8 3.5Q443.9-9.3 427.2 15.7L301.3 204.2 360 330.7Q373.5 359.7 344.6 373.3L83.2 496.5Q56.1 509.3 72.8 484.3L198.7 295.8 140 169.3Q126.5 140.3 155.4 126.7Z"/>
            </svg>
            <span class="mark__sheen"></span>
          </div>
          <div class="dial__readout" data-depth="10" aria-hidden="true">
            <span class="dial__hour"><span data-dial-hour>00</span><small>h</small></span>
            <span class="dial__status" data-dial-status>Brief received</span>
          </div>
        </div>
        <p class="dial__hint" data-intro="4" aria-hidden="true"><svg class="ic"><use href="#i-arrow-l"/></svg><span>Drag the dial through the 48&nbsp;hours</span><svg class="ic"><use href="#i-arrow-r"/></svg></p>
      </div>
    </div>
  </section>

  <!-- Marquee of what's included -->
  <section class="marquee" aria-label="Included in every plan">
    <div class="marquee__viewport" data-marquee>
      <div class="marquee__track">
        <ul class="marquee__row">
          <li>Ultra-luxury design</li>
          <li>Built from scratch</li>
          <li>Free hosting, forever</li>
          <li>Free maintenance, forever</li>
          <li>Free WhatsApp API</li>
          <li>SEO-optimized content</li>
          <li>Unlimited pages</li>
          <li>Unlimited revisions</li>
          <li>Live in 48 hours</li>
          <li>Cancel anytime</li>
        </ul>
        <ul class="marquee__row" aria-hidden="true">
          <li>Ultra-luxury design</li>
          <li>Built from scratch</li>
          <li>Free hosting, forever</li>
          <li>Free maintenance, forever</li>
          <li>Free WhatsApp API</li>
          <li>SEO-optimized content</li>
          <li>Unlimited pages</li>
          <li>Unlimited revisions</li>
          <li>Live in 48 hours</li>
          <li>Cancel anytime</li>
        </ul>
      </div>
    </div>
  </section>

  <!-- The problem: money or time -->
  <section class="section trap" id="problem" aria-labelledby="trap-title">
    <div class="wrap">
      <div class="section-head">
        <p class="eyebrow" data-reveal><span class="eyebrow__n">01</span><span class="eyebrow__line" aria-hidden="true"></span>{{ $c['trap_eyebrow'] ?? '' }}</p>
        <h2 class="h2" id="trap-title" data-split>{{ $c['trap_title'] ?? '' }}@if(!empty($c['trap_accent'])) <em class="lux">{{ $c['trap_accent'] }}</em>@endif</h2>
        <p class="lead" data-reveal>{{ $c['trap_lead'] ?? '' }}</p>
      </div>

      <div class="trap__ui" data-trap data-reveal>
        <div class="trap__map bezel" aria-hidden="true">
          <div class="bezel__core trap__plot" data-trap-plot data-active="agency">
            <span class="trap__zone trap__zone--sweet"><span>The sweet spot</span></span>
            <span class="trap__zone trap__zone--worst"><span>Expensive and slow</span></span>
            <span class="trap__axis trap__axis--y">More money</span>
            <span class="trap__axis trap__axis--x">More of your time</span>
            <svg class="trap__drift" viewBox="0 0 100 100" preserveAspectRatio="none">
              <path class="trap__drift-line trap__drift-line--builder" d="M74 62 L74 34"/>
              <path class="trap__drift-line trap__drift-line--agency" d="M24 18 L24 6"/>
            </svg>
            <span class="trap__drift-tag trap__drift-tag--builder">Price climbs with features</span>
            <span class="trap__drift-tag trap__drift-tag--agency">Extra fees for changes</span>
            <span class="trap__node trap__node--agency" data-node="agency"><i class="trap__dot"></i><b>Agency</b></span>
            <span class="trap__node trap__node--builder" data-node="builder"><i class="trap__dot"></i><b>Website builder</b></span>
            <span class="trap__node trap__node--us" data-node="us"><i class="trap__dot"><svg viewBox="0 0 500 500"><use href="#fw-mark"/></svg></i><b>FAST WEBS</b></span>
          </div>
        </div>

        <div class="trap__info">
          <div class="trap__tabs" role="tablist" aria-label="Ways to get a website">
            <button class="trap__tab" type="button" role="tab" id="trap-tab-agency" aria-controls="trap-agency" aria-selected="true" data-trap-tab="agency">Hire an agency</button>
            <button class="trap__tab" type="button" role="tab" id="trap-tab-builder" aria-controls="trap-builder" aria-selected="false" tabindex="-1" data-trap-tab="builder">Use a builder</button>
            <button class="trap__tab trap__tab--us" type="button" role="tab" id="trap-tab-us" aria-controls="trap-us" aria-selected="false" tabindex="-1" data-trap-tab="us">FAST WEBS</button>
          </div>

          <div class="trap__panel" id="trap-agency" role="tabpanel" aria-labelledby="trap-tab-agency" tabindex="0">
            <p class="trap__verdict trap__verdict--bad"><svg class="ic" aria-hidden="true"><use href="#i-x"/></svg>Costs you money</p>
            <dl class="trap__facts"><div><dt>Upfront</dt><dd>A large fee before launch</dd></div><div><dt>Time to go live</dt><dd>Usually weeks</dd></div><div><dt>Who does the work</dt><dd>The agency, after rounds of meetings</dd></div><div><dt>Changes after launch</dt><dd>Billed as extra work</dd></div><div><dt>Every month</dt><dd>Hosting and care often cost extra</dd></div></dl>
          </div>

          <div class="trap__panel" id="trap-builder" role="tabpanel" aria-labelledby="trap-tab-builder" tabindex="0">
            <p class="trap__verdict trap__verdict--bad"><svg class="ic" aria-hidden="true"><use href="#i-clock"/></svg>Costs you time</p>
            <dl class="trap__facts"><div><dt>Upfront</dt><dd>Low: a monthly plan</dd></div><div><dt>Time to go live</dt><dd>As long as it takes you</dd></div><div><dt>Who does the work</dt><dd>You: design, writing, building, fixing</dd></div><div><dt>Changes after launch</dt><dd>You make them yourself</dd></div><div><dt>Every month</dt><dd>The bill grows as you add features</dd></div></dl>
          </div>

          <div class="trap__panel trap__panel--us" id="trap-us" role="tabpanel" aria-labelledby="trap-tab-us" tabindex="0">
            <p class="trap__verdict trap__verdict--good"><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg>Saves you both</p>
            <dl class="trap__facts"><div><dt>Upfront</dt><dd>$0, no setup fee</dd></div><div><dt>Time to go live</dt><dd>48 hours after your brief</dd></div><div><dt>Who does the work</dt><dd>Our team. You give us one call and one brief</dd></div><div><dt>Changes after launch</dt><dd>Included, usually live in 24 to 48 working hours</dd></div><div><dt>Every month</dt><dd>$50, with every feature included</dd></div></dl>
            <a class="btn btn--primary magnetic" href="{{ route('contact') }}#contact-form" data-inquiry="consult"><span class="btn__label">Book a free call</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-calendar"/></svg></span></a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- The offer -->
  <section class="section offer" id="included" aria-labelledby="offer-title">
    <div class="wrap offer__layout">
      <div class="offer__aside">
        <div class="offer__sticky">
          <p class="eyebrow" data-reveal><span class="eyebrow__n">02</span><span class="eyebrow__line" aria-hidden="true"></span>{{ $c['offer_eyebrow'] ?? '' }}</p>
          <h2 class="h2" id="offer-title" data-split>{{ $c['offer_title'] ?? '' }}@if(!empty($c['offer_accent'])) <em class="lux">{{ $c['offer_accent'] }}</em>@endif</h2>
          <div class="price-card bezel" data-tilt data-reveal>
            <div class="bezel__core price-card__core">
              <span class="price-card__shine" aria-hidden="true"></span>
              <p class="price-card__name">Luxury Website</p>
              <p class="price"><span class="price__cur">$</span><span class="price__num">50</span><span class="price__per">/month</span></p>
              <p class="price-card__terms">No setup fee. No contract. Cancel anytime.</p>
              <ul class="checks" data-checks>
                <li data-check="0"><span class="checks__box"><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg></span>Ultra-luxury website</li>
                <li data-check="0"><span class="checks__box"><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg></span>Built from scratch</li>
                <li data-check="1"><span class="checks__box"><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg></span>Custom backend</li>
                <li data-check="2"><span class="checks__box"><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg></span>WhatsApp API</li>
                <li data-check="3"><span class="checks__box"><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg></span>Free hosting</li>
                <li data-check="4"><span class="checks__box"><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg></span>SEO content</li>
                <li data-check="5"><span class="checks__box"><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg></span>Free maintenance</li>
                <li data-check="6"><span class="checks__box"><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg></span>Development team</li>
                <li data-check="7"><span class="checks__box"><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg></span>Unlimited pages</li>
                <li data-check="7"><span class="checks__box"><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg></span>Unlimited revisions</li>
                <li data-check="8"><span class="checks__box"><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg></span>Edits in 24&nbsp;to&nbsp;48&nbsp;h</li>
                <li data-check="9"><span class="checks__box"><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg></span>100% ownership</li>
              </ul>
              <a class="btn btn--primary btn--block magnetic" href="{{ route('contact') }}#contact-form" data-inquiry="pricing"><span class="btn__label">Book a free call</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-calendar"/></svg></span></a>
            </div>
          </div>
        </div>
      </div>

      <ol class="offer__list">
        @foreach ($c['offer_features'] ?? [] as $feature)
        <li class="feature" data-feature="{{ $loop->index }}">
          <span class="feature__icon"><svg class="ic" aria-hidden="true"><use href="#{{ $feature['icon'] ?? 'i-check' }}"/></svg></span>
          <h3 class="feature__title">{{ $feature['title'] ?? '' }}</h3>
          <p>{{ $feature['text'] ?? '' }}</p>
        </li>
        @endforeach
      </ol>
    </div>
  </section>

  <!-- Under the surface: the lens -->
  <section class="section xray-section" id="built" aria-labelledby="xray-title">
    <div class="wrap">
      <div class="section-head">
        <p class="eyebrow" data-reveal><span class="eyebrow__n">03</span><span class="eyebrow__line" aria-hidden="true"></span>{{ $c['xray_eyebrow'] ?? '' }}</p>
        <h2 class="h2" id="xray-title" data-split>{{ $c['xray_title'] ?? '' }}@if(!empty($c['xray_accent'])) <em class="lux">{{ $c['xray_accent'] }}</em>@endif</h2>
        <p class="lead" data-reveal>{{ $c['xray_lead'] ?? '' }}</p>
      </div>

      <div class="xray" data-xray data-reveal>
        <div class="xray__frame">
          <div class="xray__bar" aria-hidden="true"><span class="browser__dots"><i></i><i></i><i></i></span><span class="xray__url"><svg class="ic" aria-hidden="true"><use href="#i-lock"/></svg><span>aurelle-hotel.com</span></span></div>
          <div class="xray__stage" data-xray-stage data-cursor-hide>
            <p class="sr-only">Concept website for a boutique hotel. Under the design: hand-written HTML and CSS, headings and descriptions written for search, a bookings backend connected to a database, a WhatsApp API connection, structured data for Google and compressed images that load only when needed.</p>

            <div class="xray__layer xray__layer--code" aria-hidden="true">
              <div class="xr xr-nav"><span class="xr__tag">&lt;header&gt;</span><span class="xr__note">Hand-written HTML and CSS</span><span class="xr__lines"><i></i><i></i><i></i></span></div>
              <div class="xr xr-kicker"><span class="xr__tag">&lt;p&gt;</span></div>
              <div class="xr xr-h"><span class="xr__tag">&lt;h1&gt;</span><span class="xr__note">Heading written for search</span><span class="xr__code">title: &ldquo;Boutique hotel by the river&rdquo;<br>meta: 155 characters</span></div>
              <div class="xr xr-p"><span class="xr__tag">&lt;p&gt;</span><span class="xr__lines"><i></i><i></i></span></div>
              <div class="xr xr-btn"><span class="xr__tag">&lt;a&gt;</span><span class="xr__note">Booking flow</span></div>
              <div class="xr xr-wa"><span class="xr__tag">WhatsApp API</span><span class="xr__code">&rarr; your phone</span></div>
              <div class="xr xr-art"><span class="xr__tag">&lt;img loading=&quot;lazy&quot;&gt;</span><span class="xr__note">WebP, 46 KB, sized for every screen</span><span class="xr__cross"></span></div>
              <div class="xr xr-book"><span class="xr__tag">Bookings backend</span><span class="xr__code">POST /api/bookings<br>&rarr; database<br>&rarr; confirmation email</span></div>
              <div class="xr xr-cards"><span class="xr__tag">Rooms</span><span class="xr__note">Managed in your backend</span><span class="xr__lines xr__lines--row"><i></i><i></i><i></i></span></div>
              <div class="xr xr-schema"><span class="xr__tag">Schema</span><span class="xr__code">&quot;@type&quot;: &quot;Hotel&quot;</span></div>
            </div>

            <div class="xray__layer xray__layer--site" aria-hidden="true">
              <div class="xs xr-nav"><b class="xs__logo">AURELLE</b><span class="xs__links"><i>Rooms</i><i>Dining</i><i>Spa</i></span><span class="xs__cta">Book a stay</span></div>
              <div class="xs xr-kicker">Boutique hotel by the river</div>
              <div class="xs xr-h">Slow mornings, made beautiful.</div>
              <div class="xs xr-p">Twelve rooms, one riverside garden and breakfast served until noon.</div>
              <div class="xs xs__btn xr-btn">Book your stay</div>
              <div class="xs xs__ghost xr-wa">Ask on WhatsApp</div>
              <div class="xs xr-art"><i class="xs__sun"></i><i class="xs__arch"></i><i class="xs__water"></i></div>
              <div class="xs xr-book"><span class="xs__field"><small>Check in</small>Fri 14</span><span class="xs__field"><small>Check out</small>Sun 16</span><span class="xs__field"><small>Guests</small>2 adults</span><span class="xs__go">Check availability</span></div>
              <div class="xs xr-cards"><span><b>Garden room</b>From $210 a night</span><span><b>River suite</b>From $340 a night</span><span><b>The loft</b>From $420 a night</span></div>
            </div>

            <span class="xray__ring" aria-hidden="true"><span class="xray__ring-tag">Under the surface</span></span>
          </div>
        </div>

        <div class="xray__side">
          <ul class="xray__keys">
            <li><button class="xray__key" type="button" data-xray-target="nav"><span class="xray__key-n">01</span><span class="xray__key-text"><b>Hand-written code</b><span>Built from scratch. No page builder and no bloat.</span></span></button></li>
            <li><button class="xray__key" type="button" data-xray-target="h"><span class="xray__key-n">02</span><span class="xray__key-text"><b>Search-ready structure</b><span>Titles, headings and descriptions written for Google.</span></span></button></li>
            <li><button class="xray__key" type="button" data-xray-target="book"><span class="xray__key-n">03</span><span class="xray__key-text"><b>Custom backend</b><span>Bookings, forms and content, stored and managed for you.</span></span></button></li>
            <li><button class="xray__key" type="button" data-xray-target="wa"><span class="xray__key-n">04</span><span class="xray__key-text"><b>WhatsApp API</b><span>Every inquiry lands straight in your WhatsApp.</span></span></button></li>
            <li><button class="xray__key" type="button" data-xray-target="art"><span class="xray__key-n">05</span><span class="xray__key-text"><b>Fast on phones</b><span>Images compressed and loaded only when needed.</span></span></button></li>
          </ul>
          <button class="xray__toggle" type="button" aria-pressed="false" data-xray-toggle><svg class="ic" aria-hidden="true"><use href="#i-layers"/></svg><span>Show everything underneath</span></button>
          <p class="caption">Concept design created by our team.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- The math: builder bills climb, ours stays flat -->
  <section class="section climb" id="math" aria-labelledby="math-title">
    <div class="wrap">
      <div class="section-head">
        <p class="eyebrow" data-reveal><span class="eyebrow__n">04</span><span class="eyebrow__line" aria-hidden="true"></span>{{ $c['math_eyebrow'] ?? '' }}</p>
        <h2 class="h2" id="math-title" data-split>{{ $c['math_title'] ?? '' }}@if(!empty($c['math_accent'])) <em class="lux">{{ $c['math_accent'] }}</em>@endif</h2>
        <p class="lead" data-reveal>{{ $c['math_lead'] ?? '' }}</p>
      </div>

      <ul class="climb__start" data-stagger aria-label="Entry-level monthly plans">
        <li><b>Webflow</b>from $15</li>
        <li><b>Squarespace</b>from $16</li>
        <li><b>Wix</b>from $17</li>
        <li><b>Shopify</b>from $29</li>
      </ul>

      <div class="climb__ui" data-climb data-reveal>
        <div class="climb__picker bezel" role="group" aria-labelledby="climb-q">
          <div class="bezel__core climb__picker-core">
            <div class="climb__head">
              <p class="climb__q" id="climb-q">Turn on what your business needs</p>
              <p class="climb__cols" aria-hidden="true"><span>On a builder</span><span>FAST WEBS</span></p>
            </div>
            <ul class="climb__list">
              <li><label class="climb__opt"><input type="checkbox" value="0" data-how="Hire a designer"><span class="climb__switch" aria-hidden="true"></span><span class="climb__name">A custom design, not a template</span><span class="climb__how"><span class="sr-only">On a builder: </span>Hire a designer</span><span class="climb__inc"><span class="sr-only">With FAST WEBS: </span>Included</span></label></li>
              <li><label class="climb__opt"><input type="checkbox" value="1" data-how="Higher plan or paid app"><span class="climb__switch" aria-hidden="true"></span><span class="climb__name">Online bookings</span><span class="climb__how"><span class="sr-only">On a builder: </span>Higher plan or paid app</span><span class="climb__inc"><span class="sr-only">With FAST WEBS: </span>Included</span></label></li>
              <li><label class="climb__opt"><input type="checkbox" value="2" data-how="Commerce plan"><span class="climb__switch" aria-hidden="true"></span><span class="climb__name">Sell products online</span><span class="climb__how"><span class="sr-only">On a builder: </span>Commerce plan</span><span class="climb__inc"><span class="sr-only">With FAST WEBS: </span>Included</span></label></li>
              <li><label class="climb__opt"><input type="checkbox" value="3" data-how="Paid app"><span class="climb__switch" aria-hidden="true"></span><span class="climb__name">Email marketing</span><span class="climb__how"><span class="sr-only">On a builder: </span>Paid app</span><span class="climb__inc"><span class="sr-only">With FAST WEBS: </span>Included</span></label></li>
              <li><label class="climb__opt"><input type="checkbox" value="4" data-how="Paid app"><span class="climb__switch" aria-hidden="true"></span><span class="climb__name">Customer reviews</span><span class="climb__how"><span class="sr-only">On a builder: </span>Paid app</span><span class="climb__inc"><span class="sr-only">With FAST WEBS: </span>Included</span></label></li>
              <li><label class="climb__opt"><input type="checkbox" value="5" data-how="Paid add-on"><span class="climb__switch" aria-hidden="true"></span><span class="climb__name">A members-only area</span><span class="climb__how"><span class="sr-only">On a builder: </span>Paid add-on</span><span class="climb__inc"><span class="sr-only">With FAST WEBS: </span>Included</span></label></li>
              <li><label class="climb__opt"><input type="checkbox" value="6" data-how="Paid app or your time"><span class="climb__switch" aria-hidden="true"></span><span class="climb__name">Help with SEO</span><span class="climb__how"><span class="sr-only">On a builder: </span>Paid app or your time</span><span class="climb__inc"><span class="sr-only">With FAST WEBS: </span>Included</span></label></li>
              <li><label class="climb__opt"><input type="checkbox" value="7" data-how="Your time or a freelancer"><span class="climb__switch" aria-hidden="true"></span><span class="climb__name">Monthly updates and fixes</span><span class="climb__how"><span class="sr-only">On a builder: </span>Your time or a freelancer</span><span class="climb__inc"><span class="sr-only">With FAST WEBS: </span>Included</span></label></li>
            </ul>
          </div>
        </div>

        <div class="climb__chart bezel">
          <figure class="bezel__core climb__chart-core">
            <div class="climb__readout">
              <div class="climb__read climb__read--them"><span class="climb__label"><i></i>Website builder</span><b class="climb__value">From $15 a month</b><span class="climb__extra" data-climb-them>No extras yet</span></div>
              <div class="climb__read climb__read--us"><span class="climb__label"><i></i>FAST WEBS</span><b class="climb__value">$50 a month</b><span class="climb__extra" data-climb-us>Everything included</span></div>
            </div>
            <svg class="climb__svg" viewBox="0 0 640 340" aria-hidden="true" focusable="false">
              <defs>
                <linearGradient id="climbArea" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#8293ae" stop-opacity="0.22"/><stop offset="1" stop-color="#8293ae" stop-opacity="0"/></linearGradient>
                <linearGradient id="climbUs" gradientUnits="userSpaceOnUse" x1="40" x2="600" y1="0" y2="0"><stop offset="0" stop-color="#0479ce"/><stop offset="1" stop-color="#35c2ef"/></linearGradient>
              </defs>
              <g class="climb__grid"><line x1="40" x2="600" y1="40" y2="40"/><line x1="40" x2="600" y1="100" y2="100"/><line x1="40" x2="600" y1="160" y2="160"/><line x1="40" x2="600" y1="220" y2="220"/><line x1="40" x2="600" y1="280" y2="280"/></g>
              <path class="climb__area" data-climb-area d="M40 280 H600 V300 H40 Z"/>
              <path class="climb__them" data-climb-path d="M40 280 H600"/>
              <line class="climb__us-glow" x1="40" x2="600" y1="150" y2="150"/>
              <line class="climb__us" x1="40" x2="600" y1="150" y2="150"/>
              <text class="climb__tag climb__tag--us" x="46" y="136">FAST WEBS: $50, every month</text>
              <text class="climb__tag climb__tag--them" x="46" y="296">Builder: from $15</text>
              <g data-climb-steps></g>
              <circle class="climb__end" r="5" cx="600" cy="280" data-climb-end/>
              <text class="climb__axis" x="600" y="326" text-anchor="end">Features you add</text>
              <text class="climb__axis" x="40" y="24">Monthly bill</text>
            </svg>
            <figcaption class="climb__note">Illustration of how builder bills usually grow as you add features. Real prices depend on the platform, plan and apps you choose. At FAST WEBS, online stores with more than 20 products are priced separately.</figcaption>
          </figure>
          <p class="sr-only" aria-live="polite" data-climb-live></p>
        </div>
      </div>

      <p class="fineprint">Entry-level prices are the cheapest paid plans at US list prices billed yearly, as shown on each platform&rsquo;s pricing page in November 2026. Prices vary by region and billing cycle and can change. Shopify, Wix, Squarespace and Webflow are trademarks of their respective owners.</p>
      <a class="link-arrow" href="{{ route('compare') }}"><span>See the full comparison</span><svg class="ic" aria-hidden="true"><use href="#i-arrow-r"/></svg></a>
    </div>
  </section>

  <!-- 48-hour process: horizontal pan -->
  <section class="pan" id="process" aria-labelledby="pan-title" data-pan>
    <div class="pan__sticky">
      <div class="wrap pan__head">
        <p class="eyebrow" data-reveal><span class="eyebrow__n">05</span><span class="eyebrow__line" aria-hidden="true"></span>{{ $c['pan_eyebrow'] ?? '' }}</p>
        <h2 class="h2" id="pan-title" data-split>{{ $c['pan_title'] ?? '' }}@if(!empty($c['pan_accent'])) <em class="lux">{{ $c['pan_accent'] }}</em>@endif</h2>
        <div class="pan__meter" aria-hidden="true">
          <span class="pan__label" data-pan-label>Before the clock</span>
          <span class="pan__bar"><i data-pan-fill></i></span>
        </div>
      </div>
      <div class="pan__viewport">
        <ol class="pan__track" data-pan-track>
          @foreach ($c['process_steps'] ?? [] as $step)
          <li class="pan__card" data-label="{{ $step['label'] ?? '' }}">
            <span class="pan__step">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
            <svg class="pan__art" aria-hidden="true"><use href="#{{ $step['icon'] ?? 'i-check' }}"/></svg>
            <h3 class="pan__title">{{ $step['title'] ?? '' }}</h3>
            <p class="pan__time">{{ $step['time'] ?? '' }}</p>
            <p>{{ $step['text'] ?? '' }}</p>
          </li>
          @endforeach
        </ol>
      </div>
    </div>
  </section>

  <!-- Showcase of concepts -->
  <section class="section showcase" id="work" aria-labelledby="work-title">
    <div class="wrap">
      <div class="section-head">
        <p class="eyebrow" data-reveal><span class="eyebrow__n">06</span><span class="eyebrow__line" aria-hidden="true"></span>{{ $c['work_eyebrow'] ?? '' }}</p>
        <h2 class="h2" id="work-title" data-split>{{ $c['work_title'] ?? '' }}@if(!empty($c['work_accent'])) <em class="lux">{{ $c['work_accent'] }}</em>@endif</h2>
        <p class="lead" data-reveal>{{ $c['work_lead'] ?? '' }}</p>
      </div>

      <div class="showcase__ui" data-tabs data-reveal>
        <div class="tabs" role="tablist" aria-label="Concept designs by industry">
          <button class="tabs__btn" type="button" role="tab" id="t-rest" aria-controls="p-rest" aria-selected="true">Restaurant</button>
          <button class="tabs__btn" type="button" role="tab" id="t-estate" aria-controls="p-estate" aria-selected="false" tabindex="-1">Real estate</button>
          <button class="tabs__btn" type="button" role="tab" id="t-law" aria-controls="p-law" aria-selected="false" tabindex="-1">Law firm</button>
          <button class="tabs__btn" type="button" role="tab" id="t-store" aria-controls="p-store" aria-selected="false" tabindex="-1">Online store</button>
          <button class="tabs__btn" type="button" role="tab" id="t-beauty" aria-controls="p-beauty" aria-selected="false" tabindex="-1">Beauty studio</button>
          <button class="tabs__btn" type="button" role="tab" id="t-build" aria-controls="p-build" aria-selected="false" tabindex="-1">Construction</button>
          <span class="tabs__ink" aria-hidden="true"></span>
        </div>

        <div class="browser">
          <div class="browser__bar" aria-hidden="true">
            <span class="browser__dots"><i></i><i></i><i></i></span>
            <span class="browser__url"><svg class="ic"><use href="#i-lock"/></svg><span data-browser-url>your-restaurant.com</span></span>
          </div>
          <div class="browser__view">

            <div class="concept concept--rest is-active" role="tabpanel" id="p-rest" aria-labelledby="t-rest" data-url="your-restaurant.com">
              <p class="sr-only">Concept: a dark, warm restaurant website with a wood-fired hero, a featured plate, menu highlights and a table booking button.</p>
              <div class="cx" aria-hidden="true">
                <div class="cx__nav"><span class="cx__logo">Ember &amp; Oak</span><span class="cx__links"><i>Menu</i><i>Story</i><i>Visit</i></span><span class="cx__btn">Book a table</span></div>
                <div class="cx__hero">
                  <div class="cx__copy">
                    <span class="cx__kicker">Open fire kitchen</span>
                    <span class="cx__h">Wood-fired, slow-cooked, worth the wait.</span>
                    <span class="cx__p">Seasonal plates cooked over oak embers, six nights a week.</span>
                    <span class="cx__row"><span class="cx__btn">Reserve now</span><span class="cx__ghost">See the menu</span></span>
                  </div>
                  <div class="cx__plate"><i class="cx__plate-rim"></i><i class="cx__plate-food"></i><i class="cx__plate-herb"></i><i class="cx__flame"></i></div>
                </div>
                <div class="cx__menu"><span><b>Ember chicken</b><em>$24</em></span><span><b>Oak-smoked short rib</b><em>$31</em></span><span><b>Charred greens</b><em>$18</em></span></div>
              </div>
            </div>

            <div class="concept concept--estate" role="tabpanel" id="p-estate" aria-labelledby="t-estate" data-url="your-realty.com" hidden>
              <p class="sr-only">Concept: a bright real estate website with a home search bar, a house illustration and featured listings with prices.</p>
              <div class="cx" aria-hidden="true">
                <div class="cx__nav"><span class="cx__logo">Northgate Homes</span><span class="cx__links"><i>Buy</i><i>Sell</i><i>Agents</i></span><span class="cx__btn">Book a viewing</span></div>
                <div class="cx__hero">
                  <div class="cx__copy">
                    <span class="cx__h">Find the home that fits your next chapter.</span>
                    <span class="cx__search"><i>Austin, TX</i><i>3+ beds</i><b>Search</b></span>
                  </div>
                  <div class="cx__house"><i class="cx__roof"></i><i class="cx__walls"></i><i class="cx__win cx__win--1"></i><i class="cx__win cx__win--2"></i><i class="cx__door"></i><i class="cx__tree"></i></div>
                </div>
                <div class="cx__cards"><span><i></i><b>$549,000</b><em>4 bd, 3 ba, Travis Heights</em></span><span><i></i><b>$412,500</b><em>3 bd, 2 ba, Mueller</em></span><span><i></i><b>$689,000</b><em>4 bd, 4 ba, Zilker</em></span></div>
              </div>
            </div>

            <div class="concept concept--law" role="tabpanel" id="p-law" aria-labelledby="t-law" data-url="your-lawfirm.com" hidden>
              <p class="sr-only">Concept: a navy and ivory law firm website with a confident serif headline, practice areas and a free case review button.</p>
              <div class="cx" aria-hidden="true">
                <div class="cx__nav"><span class="cx__logo">Hartwell &amp; Reed</span><span class="cx__links"><i>Practice areas</i><i>Attorneys</i><i>Insights</i></span><span class="cx__btn">Free case review</span></div>
                <div class="cx__hero">
                  <div class="cx__copy">
                    <span class="cx__kicker">Attorneys at law</span>
                    <span class="cx__h">Clear counsel when it matters most.</span>
                    <span class="cx__p">Business, property and family law for clients who want straight answers.</span>
                    <span class="cx__row"><span class="cx__btn">Speak to an attorney</span></span>
                  </div>
                  <div class="cx__pillars"><i></i><i></i><i></i><i></i><b></b></div>
                </div>
                <div class="cx__areas"><span>Corporate</span><span>Property</span><span>Family</span><span>Employment</span></div>
              </div>
            </div>

            <div class="concept concept--store" role="tabpanel" id="p-store" aria-labelledby="t-store" data-url="your-store.com" hidden>
              <p class="sr-only">Concept: a soft blush skincare store with product bottles, prices and add to cart buttons.</p>
              <div class="cx" aria-hidden="true">
                <div class="cx__nav"><span class="cx__logo">Lumen Skin</span><span class="cx__links"><i>Shop</i><i>Rituals</i><i>About</i></span><span class="cx__cart">Cart <b>2</b></span></div>
                <div class="cx__hero">
                  <div class="cx__copy">
                    <span class="cx__h">Skincare that shows up for you.</span>
                    <span class="cx__p">Clean formulas, made in small batches.</span>
                    <span class="cx__row"><span class="cx__btn">Shop the range</span></span>
                  </div>
                  <div class="cx__bottles"><i class="cx__bottle cx__bottle--1"></i><i class="cx__bottle cx__bottle--2"></i><i class="cx__bottle cx__bottle--3"></i></div>
                </div>
                <div class="cx__products"><span><b>Daily serum</b><em>$34</em><i>Add to cart</i></span><span><b>Cloud cream</b><em>$28</em><i>Add to cart</i></span><span><b>Night oil</b><em>$42</em><i>Add to cart</i></span></div>
              </div>
            </div>

            <div class="concept concept--beauty" role="tabpanel" id="p-beauty" aria-labelledby="t-beauty" data-url="your-salon.com" hidden>
              <p class="sr-only">Concept: a plum and rose beauty studio website with an online booking widget showing days and time slots.</p>
              <div class="cx" aria-hidden="true">
                <div class="cx__nav"><span class="cx__logo">Velvet Room</span><span class="cx__links"><i>Services</i><i>Gallery</i><i>Team</i></span><span class="cx__btn">Book now</span></div>
                <div class="cx__hero">
                  <div class="cx__copy">
                    <span class="cx__kicker">Hair, nails and lashes</span>
                    <span class="cx__h">Your hour of calm, beautifully done.</span>
                    <span class="cx__p">Book in 30 seconds. Pick a stylist, a time and relax.</span>
                  </div>
                  <div class="cx__booking">
                    <span class="cx__days"><i>Mon<b>12</b></i><i class="on">Tue<b>13</b></i><i>Wed<b>14</b></i><i>Thu<b>15</b></i></span>
                    <span class="cx__slots"><i>10:00</i><i class="on">11:30</i><i>14:00</i><i>16:30</i></span>
                    <span class="cx__btn">Confirm booking</span>
                  </div>
                </div>
              </div>
            </div>

            <div class="concept concept--build" role="tabpanel" id="p-build" aria-labelledby="t-build" data-url="your-construction.com" hidden>
              <p class="sr-only">Concept: a bold black and yellow construction website with a large headline, a crane illustration and project highlights.</p>
              <div class="cx" aria-hidden="true">
                <div class="cx__nav"><span class="cx__logo">Stonebridge Build</span><span class="cx__links"><i>Projects</i><i>Services</i><i>Safety</i></span><span class="cx__btn">Get a quote</span></div>
                <div class="cx__hero">
                  <div class="cx__copy">
                    <span class="cx__h">Built to last. Delivered on time.</span>
                    <span class="cx__p">Commercial and residential builds, start to finish.</span>
                    <span class="cx__row"><span class="cx__btn">Start your project</span></span>
                  </div>
                  <div class="cx__crane"><i class="cx__mast"></i><i class="cx__jib"></i><i class="cx__cable"></i><i class="cx__block cx__block--1"></i><i class="cx__block cx__block--2"></i></div>
                </div>
                <div class="cx__stats"><span><b>Since 1998</b><em>Family owned</em></span><span><b>Licensed</b><em>And fully insured</em></span><span><b>On time</b><em>Every milestone</em></span></div>
              </div>
            </div>

          </div>
        </div>
        <p class="caption">Concept designs created by our team to show range. Your website is designed from scratch for your business.</p>
      </div>
    </div>
  </section>

  <!-- Template vs custom -->
  <section class="section ba-section" aria-labelledby="ba-title">
    <div class="wrap">
      <div class="section-head">
        <p class="eyebrow" data-reveal><span class="eyebrow__n">07</span><span class="eyebrow__line" aria-hidden="true"></span>{{ $c['ba_eyebrow'] ?? '' }}</p>
        <h2 class="h2" id="ba-title" data-split>{{ $c['ba_title'] ?? '' }}@if(!empty($c['ba_accent'])) <em class="lux">{{ $c['ba_accent'] }}</em>@endif</h2>
      </div>
      <div class="ba" data-ba data-reveal data-cursor="Drag">
        <div class="ba__pane ba__pane--custom" aria-hidden="true">
          <div class="cu">
            <div class="cu__bar"><span class="cu__logo">Harbor <em>Dental Studio</em></span><span class="cu__menu"><i>Treatments</i><i>Our team</i><i>Visit</i></span><span class="cu__btn">Book a visit</span></div>
            <div class="cu__hero">
              <div class="cu__copy"><span class="cu__kicker">Modern dentistry, downtown</span><span class="cu__h">Calm, unhurried care for brighter smiles.</span><span class="cu__p">Same-week appointments, gentle hands and honest pricing.</span><span class="cu__row"><span class="cu__btn">Book a visit</span><span class="cu__ghost">Meet the team</span></span></div>
              <div class="cu__art"><span class="cu__arch"><i></i></span><span class="cu__slot"><b>Next available</b>Tomorrow, 9:30 am</span><span class="cu__chip">Same-week visits</span></div>
            </div>
            <div class="cu__tags"><span>Invisalign</span><span>Whitening</span><span>Implants</span><span>Emergency care</span></div>
          </div>
        </div>
        <div class="ba__pane ba__pane--template" aria-hidden="true">
          <div class="tp">
            <div class="tp__bar"><span class="tp__logo">LOGO</span><span class="tp__menu">Home | About | Services | Contact</span></div>
            <div class="tp__hero"><span class="tp__img"><svg viewBox="0 0 64 48"><path d="M4 42 22 20l10 12 8-8 20 18z" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="46" cy="12" r="5" fill="none" stroke="currentColor" stroke-width="2"/></svg></span><span class="tp__h">Welcome to Our Website</span><span class="tp__p">We are a dental clinic. We offer many services. Please contact us for more information.</span><span class="tp__btn">Click Here</span></div>
            <div class="tp__cols"><span><b>Service 1</b><i></i><i></i></span><span><b>Service 2</b><i></i><i></i></span><span><b>Service 3</b><i></i><i></i></span></div>
          </div>
        </div>
        <div class="ba__divider" aria-hidden="true"><span class="ba__knob"><svg class="ic"><use href="#i-arrow-l"/></svg><svg class="ic"><use href="#i-arrow-r"/></svg></span></div>
        <label class="sr-only" for="ba-range">Slide to compare a FAST WEBS design with a typical template</label>
        <input class="ba__range" id="ba-range" type="range" min="0" max="100" value="50">
        <span class="ba__tag ba__tag--left" aria-hidden="true">FAST WEBS design</span>
        <span class="ba__tag ba__tag--right" aria-hidden="true">Typical template</span>
      </div>
    </div>
  </section>

  <!-- Team on call -->
  <section class="section team" aria-labelledby="team-title">
    <div class="wrap team__layout">
      <figure class="phone" data-chat data-reveal>
        <div class="phone__frame">
          <div class="phone__top">
            <span class="phone__avatar" aria-hidden="true"><svg viewBox="0 0 500 500"><use href="#fw-mark"/></svg></span>
            <span class="phone__who"><strong>FAST WEBS team</strong><small data-chat-status>online</small></span>
          </div>
          <ol class="chat">
            <li class="msg msg--in">Hi! Can you add our new spring menu and change Sunday hours to 10&nbsp;am to 4&nbsp;pm?<time>9:12</time></li>
            <li class="msg msg--out">Absolutely. Both changes will be live within 24&nbsp;to&nbsp;48 working hours.<time>9:14</time></li>
            <li class="msg msg--typing" aria-hidden="true"><span></span><span></span><span></span></li>
            <li class="msg msg--out">All done. Your spring menu page is live and Sunday now shows 10&nbsp;am to 4&nbsp;pm.<time>Next day, 11:02</time></li>
            <li class="msg msg--in">That was fast. Thank you!<time>11:05</time></li>
          </ol>
        </div>
        <figcaption>Example conversation</figcaption>
      </figure>
      <div class="team__copy">
        <p class="eyebrow" data-reveal><span class="eyebrow__n">08</span><span class="eyebrow__line" aria-hidden="true"></span>{{ $c['team_eyebrow'] ?? '' }}</p>
        <h2 class="h2" id="team-title" data-split>{{ $c['team_title'] ?? '' }}@if(!empty($c['team_accent'])) <em class="lux">{{ $c['team_accent'] }}</em>@endif</h2>
        <p class="lead" data-reveal>{{ $c['team_lead'] ?? '' }}</p>
        <ul class="chips" data-stagger>
          <li>New service page</li>
          <li>Price update</li>
          <li>Seasonal offer</li>
          <li>Fresh photos</li>
          <li>Opening hours</li>
          <li>Blog post</li>
          <li>New product</li>
          <li>Menu changes</li>
        </ul>
        <a class="btn btn--ghost magnetic" href="{{ route('how-it-works') }}#after-launch"><span class="btn__label">How edits work</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow"/></svg></span></a>
      </div>
    </div>
  </section>

  <!-- Global clocks -->
  <section class="section global" aria-labelledby="global-title">
    <div class="wrap">
      <div class="section-head">
        <p class="eyebrow" data-reveal><span class="eyebrow__n">09</span><span class="eyebrow__line" aria-hidden="true"></span>{{ $c['global_eyebrow'] ?? '' }}</p>
        <h2 class="h2" id="global-title" data-split>{{ $c['global_title'] ?? '' }}@if(!empty($c['global_accent'])) <em class="lux">{{ $c['global_accent'] }}</em>@endif</h2>
        <p class="lead" data-reveal>{{ $c['global_lead'] ?? '' }}</p>
      </div>
      <ul class="clocks" data-clocks data-stagger>
        <li class="clock" data-tz="America/New_York"><span class="clock__city">New York</span><span class="clock__time" data-time>--:--</span><span class="clock__meta"><svg class="ic" aria-hidden="true"><use href="#i-sun"/></svg><span data-day>Local time</span></span></li>
        <li class="clock" data-tz="America/Toronto"><span class="clock__city">Toronto</span><span class="clock__time" data-time>--:--</span><span class="clock__meta"><svg class="ic" aria-hidden="true"><use href="#i-sun"/></svg><span data-day>Local time</span></span></li>
        <li class="clock" data-tz="Europe/London"><span class="clock__city">London</span><span class="clock__time" data-time>--:--</span><span class="clock__meta"><svg class="ic" aria-hidden="true"><use href="#i-sun"/></svg><span data-day>Local time</span></span></li>
        <li class="clock" data-tz="Europe/Dublin"><span class="clock__city">Dublin</span><span class="clock__time" data-time>--:--</span><span class="clock__meta"><svg class="ic" aria-hidden="true"><use href="#i-sun"/></svg><span data-day>Local time</span></span></li>
        <li class="clock" data-tz="Asia/Riyadh"><span class="clock__city">Riyadh</span><span class="clock__time" data-time>--:--</span><span class="clock__meta"><svg class="ic" aria-hidden="true"><use href="#i-sun"/></svg><span data-day>Local time</span></span></li>
        <li class="clock" data-tz="Asia/Dubai"><span class="clock__city">Dubai</span><span class="clock__time" data-time>--:--</span><span class="clock__meta"><svg class="ic" aria-hidden="true"><use href="#i-sun"/></svg><span data-day>Local time</span></span></li>
        <li class="clock" data-tz="Australia/Sydney"><span class="clock__city">Sydney</span><span class="clock__time" data-time>--:--</span><span class="clock__meta"><svg class="ic" aria-hidden="true"><use href="#i-sun"/></svg><span data-day>Local time</span></span></li>
        <li class="clock clock--studio" data-tz="Asia/Karachi"><span class="clock__city">Our studio, Pakistan</span><span class="clock__time" data-time>--:--</span><span class="clock__meta"><svg class="ic" aria-hidden="true"><use href="#i-sun"/></svg><span data-day>Local time</span></span></li>
      </ul>
    </div>
  </section>

  <!-- Risk reversal -->
  <section class="section risk" aria-labelledby="risk-title">
    <div class="wrap">
      <div class="section-head">
        <p class="eyebrow" data-reveal><span class="eyebrow__n">10</span><span class="eyebrow__line" aria-hidden="true"></span>{{ $c['risk_eyebrow'] ?? '' }}</p>
        <h2 class="h2" id="risk-title" data-split>{{ $c['risk_title'] ?? '' }}@if(!empty($c['risk_accent'])) <em class="lux">{{ $c['risk_accent'] }}</em>@endif</h2>
      </div>
      <div class="bento" data-stagger>
        <article class="bento__cell bento__cell--fee">
          <div class="odo" aria-hidden="true" data-odo><span class="odo__cur">$</span><span class="odo__window"><span class="odo__reel"><i>0</i><i>9</i><i>8</i><i>7</i><i>6</i><i>5</i><i>4</i><i>3</i><i>2</i><i>1</i><i>0</i><i>9</i><i>8</i><i>7</i><i>6</i><i>5</i><i>4</i><i>3</i><i>2</i><i>1</i><i>0</i></span></span></div>
          <ul class="receipt">
            <li><span>Custom design</span><b>Included</b></li>
            <li><span>Build and launch</span><b>Included</b></li>
            <li><span>Hosting setup</span><b>Included</b></li>
            <li class="receipt__total"><span>Due upfront</span><b>$0</b></li>
          </ul>
          <h3>No setup fee</h3>
          <p>You pay $50 a month and nothing upfront. Design, build and launch are part of the plan.</p>
        </article>
        <article class="bento__cell bento__cell--contract">
          <div class="lockart" aria-hidden="true">
            <svg viewBox="0 0 160 120"><rect class="lockart__doc" x="18" y="10" width="76" height="100" rx="8"/><path class="lockart__line" d="M32 34h48M32 48h48M32 62h36M32 76h44"/><g class="lockart__lock"><path class="lockart__shackle" d="M110 58V46a14 14 0 0 1 28 0v12"/><rect class="lockart__body" x="102" y="58" width="44" height="36" rx="8"/><circle class="lockart__hole" cx="124" cy="74" r="4"/></g></svg>
          </div>
          <h3>No binding contract</h3>
          <p>No minimum term and no long agreement to sign. Stay because it works for you.</p>
        </article>
        <article class="bento__cell bento__cell--cancel">
          <div class="togart" aria-hidden="true"><span class="togart__label">Month to month</span><span class="togart__track"><span class="togart__thumb"></span></span></div>
          <h3>Cancel anytime</h3>
          <p>Month to month, always. Cancel whenever you like.</p>
        </article>
        <article class="bento__cell bento__cell--own">
          <div class="certart" aria-hidden="true"><span class="certart__seal"><svg class="ic"><use href="#i-key"/></svg></span><span class="certart__lines"><b>Registered owner</b><em>Your business</em></span></div>
          <h3>100% yours</h3>
          <p>Your website is in your name. After 6 months, request your files anytime, whether you stay or not.</p>
        </article>
        <article class="bento__cell bento__cell--rev">
          <svg class="infart" viewBox="0 0 120 60" aria-hidden="true"><path class="infart__base" d="M30 46c-9 0-16-7-16-16s7-16 16-16c16 0 28 32 44 32 9 0 16-7 16-16s-7-16-16-16C58 14 46 46 30 46z"/><path class="infart__run" pathLength="1" d="M30 46c-9 0-16-7-16-16s7-16 16-16c16 0 28 32 44 32 9 0 16-7 16-16s-7-16-16-16C58 14 46 46 30 46z"/></svg>
          <h3>Unlimited revisions</h3>
          <p>Not quite right? Ask again. There&rsquo;s no cap on changes, before or after launch.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- Online stores -->
  <section class="section store" id="store" aria-labelledby="store-title">
    <div class="wrap store__layout">
      <div class="store__copy">
        <p class="eyebrow" data-reveal><span class="eyebrow__n">11</span><span class="eyebrow__line" aria-hidden="true"></span>{{ $c['store_eyebrow'] ?? '' }}</p>
        <h2 class="h2" id="store-title" data-split>{{ $c['store_title'] ?? '' }}@if(!empty($c['store_accent'])) <em class="lux">{{ $c['store_accent'] }}</em>@endif</h2>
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

  <!-- Other services, each sold separately -->
  <section class="section addons" id="services" aria-labelledby="addons-title">
    <div class="wrap">
      <div class="section-head">
        <p class="eyebrow" data-reveal><span class="eyebrow__n">12</span><span class="eyebrow__line" aria-hidden="true"></span>{{ $c['addons_eyebrow'] ?? '' }}</p>
        <h2 class="h2" id="addons-title" data-split>{{ $c['addons_title'] ?? '' }}@if(!empty($c['addons_accent'])) <em class="lux">{{ $c['addons_accent'] }}</em>@endif</h2>
        <p class="lead" data-reveal>{{ $c['addons_lead'] ?? '' }}</p>
      </div>
      <ol class="addon-stack">
        <li class="addon addon--social" style="--i:0">
          <div class="addon__copy">
            <p class="addon__price"><strong>$50</strong> a month</p>
            <h3 class="addon__title">Social Media Management&nbsp;– SMM</h3>
            <p class="addon__desc">Social media marketing done for you: on-brand posts, reels and carousels, planned around your goals.</p>
            <ul class="addon__list">
              <li>12 posts every month</li>
              <li>3 reels a month</li>
              <li>Carousel posts</li>
              <li>Monthly marketing strategy</li>
              <li>Organic reach growth</li>
              <li>Monthly performance report</li>
            </ul>
            <div class="addon__ctas">
              <a class="btn btn--primary magnetic" href="{{ route('contact') }}#contact-form" data-inquiry="social"><span class="btn__label">Get Social Media Management</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow"/></svg></span></a>
              <a class="link-arrow" href="{{ route('services') }}#social-media"><span>Everything included</span><svg class="ic" aria-hidden="true"><use href="#i-arrow-r"/></svg></a>
            </div>
          </div>
          <div class="addon__art">
            <div class="mock-social" aria-hidden="true" data-reveal>
              <div class="mock-social__head"><span class="mock-social__avatar"><svg viewBox="0 0 500 500"><use href="#fw-mark"/></svg></span><span class="mock-social__who"><b>yourbusiness</b><i>12 posts this month</i></span></div>
              <div class="mock-social__grid">
                <span class="t t--1"></span><span class="t t--reel"><svg class="ic"><use href="#i-play"/></svg></span><span class="t t--2"></span>
                <span class="t t--car"><svg class="ic"><use href="#i-stack"/></svg></span><span class="t t--3"></span><span class="t t--4"></span>
                <span class="t t--5"></span><span class="t t--6"></span><span class="t t--reel"><svg class="ic"><use href="#i-play"/></svg></span>
                <span class="t t--car"><svg class="ic"><use href="#i-stack"/></svg></span><span class="t t--reel"><svg class="ic"><use href="#i-play"/></svg></span><span class="t t--7"></span>
              </div>
            </div>
          </div>
        </li>
        <li class="addon addon--seo" style="--i:1">
          <div class="addon__copy">
            <p class="addon__price"><strong>$50</strong> a month</p>
            <h3 class="addon__title">Search Engine Optimization&nbsp;– SEO</h3>
            <p class="addon__desc">Search engine optimization that helps the right customers find you on Google, with a clear report every month.</p>
            <ul class="addon__list">
              <li>Keyword research</li>
              <li>Meta tags on every page</li>
              <li>On-page and technical SEO</li>
              <li>Local SEO and Google Business Profile</li>
              <li>Competitor tracking</li>
              <li>Monthly ranking report</li>
            </ul>
            <div class="addon__ctas">
              <a class="btn btn--primary magnetic" href="{{ route('contact') }}#contact-form" data-inquiry="seo"><span class="btn__label">Get Search Engine Optimization</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow"/></svg></span></a>
              <a class="link-arrow" href="{{ route('services') }}#seo"><span>Everything included</span><svg class="ic" aria-hidden="true"><use href="#i-arrow-r"/></svg></a>
            </div>
          </div>
          <div class="addon__art">
            <div class="mock-seo" aria-hidden="true" data-reveal>
              <div class="mock-seo__bar"><svg class="ic"><use href="#i-search"/></svg><span>family dentist austin</span></div>
              <div class="mock-seo__result">
                <span class="mock-seo__url">yourpractice.com &rsaquo; family-dentistry</span>
                <span class="mock-seo__title">Family Dentist in Austin, TX | Your Practice</span>
                <span class="mock-seo__desc">Gentle, modern dentistry with same-week appointments and clear prices. Book online today.</span>
              </div>
              <div class="mock-seo__code"><span>&lt;title&gt;</span>Family Dentist in Austin, TX<span>&lt;/title&gt;</span></div>
              <div class="mock-seo__chips"><i>dentist near me</i><i>family dentist</i><i>austin dentist</i></div>
            </div>
          </div>
        </li>
        <li class="addon addon--security" style="--i:2">
          <div class="addon__copy">
            <p class="addon__price"><strong>$50</strong> a month</p>
            <h3 class="addon__title">Cybersecurity</h3>
            <p class="addon__desc">Cybersecurity for your site: active protection for your website and your customers&rsquo; data, monitored continuously and reported monthly.</p>
            <ul class="addon__list">
              <li>Website firewall</li>
              <li>Malware scanning</li>
              <li>Regular off-site backups</li>
              <li>Uptime monitoring</li>
              <li>DDoS protection</li>
              <li>Monthly security report</li>
            </ul>
            <div class="addon__ctas">
              <a class="btn btn--primary magnetic" href="{{ route('contact') }}#contact-form" data-inquiry="security"><span class="btn__label">Get Cybersecurity</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow"/></svg></span></a>
              <a class="link-arrow" href="{{ route('services') }}#security"><span>Everything included</span><svg class="ic" aria-hidden="true"><use href="#i-arrow-r"/></svg></a>
            </div>
          </div>
          <div class="addon__art">
            <div class="mock-sec" aria-hidden="true" data-reveal>
              <div class="mock-sec__shield"><svg class="ic"><use href="#i-shield"/></svg><i class="mock-sec__scan"></i></div>
              <ul class="mock-sec__rows">
                <li><span>Firewall</span><b>Active</b></li>
                <li><span>Malware scan</span><b>Clean</b></li>
                <li><span>Backups</span><b>Up to date</b></li>
                <li><span>Uptime</span><b>Online</b></li>
              </ul>
            </div>
          </div>
        </li>
        <li class="addon addon--app" style="--i:3">
          <div class="addon__copy">
            <p class="addon__price"><span class="svc__from">from</span> <strong>$500</strong> a month</p>
            <h3 class="addon__title">Mobile Application Development</h3>
            <p class="addon__desc">A custom app for iPhone and Android, designed, built and looked after by our team. Bookings, orders and loyalty in your customers&rsquo; pockets.</p>
            <ul class="addon__list">
              <li>Custom app design</li>
              <li>iPhone and Android</li>
              <li>Backend and admin panel</li>
              <li>Push notifications</li>
              <li>App Store and Google Play publishing</li>
              <li>Ongoing updates and maintenance</li>
            </ul>
            <div class="addon__ctas">
              <a class="btn btn--primary magnetic" href="{{ route('contact') }}#contact-form" data-inquiry="app"><span class="btn__label">Plan your app</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow"/></svg></span></a>
              <a class="link-arrow" href="{{ route('services') }}#mobile-app"><span>Everything included</span><svg class="ic" aria-hidden="true"><use href="#i-arrow-r"/></svg></a>
            </div>
          </div>
          <div class="addon__art">
            <div class="mock-app" aria-hidden="true" data-reveal>
              <div class="mock-app__phone">
                <div class="mock-app__notch"></div>
                <div class="mock-app__push"><span class="mock-app__push-icon"><svg viewBox="0 0 500 500"><use href="#fw-mark"/></svg></span><span><b>Your Business</b><i>Your table is booked for 7:30 pm.</i></span></div>
                <div class="mock-app__screen">
                  <div class="mock-app__top"><b>Good evening</b><i>Your rewards: 240 points</i></div>
                  <div class="mock-app__hero"><span>Weekend offer</span><b>20% off</b></div>
                  <div class="mock-app__grid"><i>Book</i><i>Order</i><i>Rewards</i><i>Account</i></div>
                  <div class="mock-app__list"><i></i><i></i><i></i></div>
                </div>
                <div class="mock-app__tabs"><i class="on"></i><i></i><i></i><i></i></div>
              </div>
            </div>
          </div>
        </li>
      </ol>
      <p class="addons__more"><a class="link-arrow" href="{{ route('services') }}#all-services"><span>See all five services</span><svg class="ic" aria-hidden="true"><use href="#i-arrow-r"/></svg></a></p>
    </div>
  </section>

  <!-- Founder -->
  <section class="section founder" aria-labelledby="founder-title">
    <div class="wrap founder__layout">
      <figure class="monogram bezel" data-reveal>
        <div class="bezel__core monogram__core">
          <canvas class="monogram__canvas" data-monogram="{{ $c['founder_initials'] }}"></canvas>
          <span class="monogram__fallback" aria-hidden="true">{{ $c['founder_initials'] }}</span>
        </div>
        <figcaption class="sr-only">Placeholder artwork showing the initials of {{ $c['founder_name'] }}, founder of FAST WEBS</figcaption>
      </figure>
      <div class="founder__copy">
        <p class="eyebrow" data-reveal><span class="eyebrow__n">13</span><span class="eyebrow__line" aria-hidden="true"></span>{{ $c['founder_eyebrow'] ?? '' }}</p>
        <h2 class="h2" id="founder-title" data-split>{{ $c['founder_title'] ?? '' }}@if(!empty($c['founder_accent'])) <em class="lux">{{ $c['founder_accent'] }}</em>@endif</h2>
        <blockquote class="quote" data-reveal>
          <p>“{{ $c['founder_quote'] }}”</p>
        </blockquote>
        <p class="founder__sig" data-reveal><strong>{{ $c['founder_name'] }}</strong><span>{{ $c['founder_role'] }}</span></p>
        <a class="link-arrow" href="{{ route('about') }}" data-reveal><span>Read our story</span><svg class="ic" aria-hidden="true"><use href="#i-arrow-r"/></svg></a>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="section faq" id="faq" aria-labelledby="faq-title">
    <div class="wrap faq__layout">
      <div class="faq__intro">
        <p class="eyebrow" data-reveal><span class="eyebrow__n">14</span><span class="eyebrow__line" aria-hidden="true"></span>{{ $c['faq_eyebrow'] ?? '' }}</p>
        <h2 class="h2" id="faq-title" data-split>{{ $c['faq_title'] ?? '' }}@if(!empty($c['faq_accent'])) <em class="lux">{{ $c['faq_accent'] }}</em>@endif</h2>
        <p class="lead" data-reveal>{{ $c['faq_lead'] ?? '' }}</p>
        <a class="btn btn--ghost magnetic" href="{{ route('contact') }}#contact-form" data-inquiry="general"><span class="btn__label">Ask a question</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow"/></svg></span></a>
      </div>
      <div class="faq__list" data-stagger>
        @include('partials.faq-list')
      </div>
    </div>
  </section>

  <!-- Final call to action -->
  <section class="cta-final" aria-labelledby="cta-title">
    <div class="cta-final__bg" aria-hidden="true">
      <div class="cta-final__rings"><i></i><i></i><i></i></div>
      <div class="cta-final__mark" data-parallax="-0.14"><svg viewBox="0 0 500 500"><use href="#fw-mark"/></svg></div>
    </div>
    <div class="wrap cta-final__inner">
      <h2 class="cta-final__title" id="cta-title" data-split>{{ $c['cta_title'] ?? '' }} <em class="lux">Go live <span data-golive-day>in 48 hours</span>.</em></h2>
      <p class="lead" data-reveal>{{ $c['cta_lead'] }}</p>
      <div class="cta-final__actions" data-reveal>
        <a class="btn btn--primary btn--lg magnetic" href="{{ route('contact') }}#contact-form" data-inquiry="consult"><span class="btn__label">Book a free call</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-calendar"/></svg></span></a>
        <a class="btn btn--ghost btn--lg magnetic" href="{{ route('start') }}"><span class="btn__label">Send your brief</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-file"/></svg></span></a>
      </div>
      <p class="cta-final__alt" data-reveal>Prefer email? Write to <a href="mailto:{{ $settings->email }}?subject=Website%20inquiry">{{ $settings->email }}</a></p>
    </div>
  </section>

</main>
@endsection
