@extends('layouts.app')

@section('body_class', 'page-services')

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
          "name": "Services",
          "item": "https://fastwebs.us/services"
        }
      ]
    },
    {
      "@type": "OfferCatalog",
      "name": "FAST WEBS services",
      "url": "https://fastwebs.us/services",
      "itemListElement": [
        {
          "@type": "Offer",
          "price": "50",
          "priceCurrency": "USD",
          "itemOffered": {
            "@type": "Service",
            "name": "Luxury Website",
            "description": "Custom-made ultra-luxury website with a complete custom backend, WhatsApp API integration, hosting, SEO-optimized content and maintenance, for $50 a month."
          }
        },
        {
          "@type": "Offer",
          "price": "50",
          "priceCurrency": "USD",
          "itemOffered": {
            "@type": "Service",
            "name": "Social Media Management – SMM",
            "description": "Social media marketing for $50 a month: 12 posts and 3 reels a month, carousel posts, a monthly marketing strategy and organic reach growth."
          }
        },
        {
          "@type": "Offer",
          "price": "50",
          "priceCurrency": "USD",
          "itemOffered": {
            "@type": "Service",
            "name": "Search Engine Optimization – SEO",
            "description": "Search engine optimization for $50 a month: keyword research, meta tags, on-page and technical SEO, local SEO and a monthly ranking report."
          }
        },
        {
          "@type": "Offer",
          "price": "50",
          "priceCurrency": "USD",
          "itemOffered": {
            "@type": "Service",
            "name": "Cybersecurity",
            "description": "Cybersecurity for your website for $50 a month: firewall, malware scanning, backups, uptime monitoring, DDoS protection and a monthly report."
          }
        },
        {
          "@type": "Offer",
          "priceCurrency": "USD",
          "priceSpecification": {
            "@type": "UnitPriceSpecification",
            "minPrice": "500",
            "priceCurrency": "USD",
            "unitCode": "MON"
          },
          "itemOffered": {
            "@type": "Service",
            "name": "Mobile Application Development",
            "description": "Custom mobile app for iPhone and Android, from $500 a month: app design, backend and admin panel, push notifications, testing, App Store and Google Play publishing, and ongoing updates and maintenance."
          }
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
      <nav class="crumbs" aria-label="Breadcrumb" data-intro="1"><ol><li><a href="{{ route('home') }}">Home</a></li><li aria-current="page">Services</li></ol></nav>
      <h1 class="page-hero__title" id="page-title" data-split data-intro="2">{{ $page->hero_title }}@if($page->hero_accent)@if($page->hero_accent_break)<br>@endif <em class="lux">{{ $page->hero_accent }}</em>@endif</h1>
      <p class="lead" data-intro="3">{{ $page->hero_lead }}</p>
      <div class="page-hero__ctas" data-intro="4">
        <a class="btn btn--primary btn--lg magnetic" href="{{ route('contact') }}#contact-form" data-inquiry="consult"><span class="btn__label">Book a free call</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-calendar"/></svg></span></a>
        <a class="btn btn--ghost btn--lg magnetic" href="#all-services"><span class="btn__label">See all services</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow"/></svg></span></a>
      </div>
      <ol class="svc-index" data-svc-index data-intro="4" aria-label="Jump to a service">
        @foreach ($services as $service)
        <li><a class="svc-index__row" href="#{{ $service->slug }}" data-svc="{{ $loop->index }}"><span class="svc-index__n">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><span class="svc-index__name">{{ $service->name }}</span><span class="svc-index__note">{{ $service->index_note }}</span><span class="svc-index__price">@if($service->price_prefix)<small class="svc-index__from">{{ $service->price_prefix }}</small> @endif${{ $service->priceNumber() }}<small>/{{ $service->period }}</small></span><span class="svc-index__go" aria-hidden="true"><svg class="ic"><use href="#i-arrow"/></svg></span></a></li>
        @endforeach
      </ol>
      <div class="svc-float" aria-hidden="true" data-svc-float><div class="svc-float__card">
        @foreach ($services as $service)
        <div class="svc-float__panel" data-panel="{{ $loop->index }}"><span class="svc-float__icon"><svg class="ic"><use href="#{{ $service->icon }}"/></svg></span><b>{{ $service->name }}</b><ul>@foreach (array_slice($service->highlights ?? [], 0, 3) as $point)<li>{{ $point }}</li>@endforeach</ul></div>
        @endforeach
      </div></div>
    </div>
  </section>

  <!-- All five services -->
  <section class="section lineup-section" id="all-services" aria-labelledby="lineup-title">
    <div class="wrap">
      <div class="section-head">
        <h2 class="h2" id="lineup-title" data-split>{{ $c['lineup_title'] ?? '' }}</h2>
        <p class="lead" data-reveal>{{ $c['lineup_lead'] ?? '' }}</p>
      </div>
      <div class="lineup" data-stagger>
        @foreach ($services as $service)
        <article class="tier lineup__card{{ $service->is_featured ? ' tier--featured' : '' }}{{ $service->slug === 'mobile-app' ? ' lineup__card--app' : '' }}">
          <span class="lineup__icon"><svg class="ic" aria-hidden="true"><use href="#{{ $service->icon }}"/></svg></span>
          <h3 class="tier__name">{{ $service->name }}</h3>
          <p class="tier__price">@if($service->price_prefix)<small class="tier__from">{{ $service->price_prefix }}</small>@endif<span class="tier__cur">$</span>{{ $service->priceNumber() }}<small>/{{ $service->period }}</small></p>
          <p class="tier__for">{{ $service->tagline }}</p>
          <ul class="tier__list">
            @foreach ($service->highlights ?? [] as $point)
            <li class="is-in"><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg>{{ $point }}</li>
            @endforeach
          </ul>
          <div class="lineup__actions">
            <a class="btn {{ $service->is_featured ? 'btn--primary' : 'btn--ghost' }} btn--block magnetic" href="{{ route('contact') }}#contact-form" data-inquiry="{{ $service->inquiry_key }}"><span class="btn__label">{{ $service->button_label }}</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow"/></svg></span></a>
            <a class="link-arrow" href="#{{ $service->slug }}"><span>What’s included</span><svg class="ic" aria-hidden="true"><use href="#i-arrow-r"/></svg></a>
          </div>
        </article>
        @endforeach
      </div>
      <p class="fineprint">Prices in US dollars. The four monthly services are $50 a month each. Mobile apps start from $500 a month; the final monthly price depends on the features you need.</p>
    </div>
  </section>

  <!-- Luxury Website -->
  <section class="section" id="website" aria-labelledby="website-title">
    <div class="wrap">
      <div class="section-head">
        <p class="svc__price">@if($s = $servicesBySlug['website'] ?? null)@if($s->price_prefix)<span class="svc__from">{{ $s->price_prefix }}</span> @endif<strong>${{ $s->priceNumber() }}</strong> a {{ $s->period }}@endif</p>
        <h2 class="h2" id="website-title" data-split>{{ $servicesBySlug['website']->detail_title ?? '' }}</h2>
        <p class="lead" data-reveal>{{ $servicesBySlug['website']->detail_lead ?? '' }}</p>
      </div>
      <div class="incl" data-stagger>
        <article class="incl__card incl__card--wide">
          <span class="incl__icon"><svg class="ic" aria-hidden="true"><use href="#i-diamond"/></svg></span>
          <h3>Custom-made ultra-luxury website</h3>
          <p>Designed from scratch for your brand, with no templates and no themes. A premium, high-converting site that earns trust at first glance and turns visitors into inquiries.</p>
        </article>
        <article class="incl__card">
          <span class="incl__icon"><svg class="ic" aria-hidden="true"><use href="#i-database"/></svg></span>
          <h3>Complete custom website backend</h3>
          <p>Everything behind the scenes, built to fit how you work: forms, bookings, products, orders and the data that runs them.</p>
        </article>
        <article class="incl__card">
          <span class="incl__icon"><svg class="ic" aria-hidden="true"><use href="#i-wa"/></svg></span>
          <h3>Free WhatsApp API integration</h3>
          <p>Inquiries, bookings and orders from your website land in WhatsApp, the app your customers already use.</p>
        </article>
        <article class="incl__card">
          <span class="incl__icon"><svg class="ic" aria-hidden="true"><use href="#i-server"/></svg></span>
          <h3>Free hosting</h3>
          <p>Your website runs on our hosting at no extra cost, for as long as you&rsquo;re with us.</p>
        </article>
        <article class="incl__card">
          <span class="incl__icon"><svg class="ic" aria-hidden="true"><use href="#i-search"/></svg></span>
          <h3>Free SEO-optimized website content</h3>
          <p>We write the words on every page, shaped around what your customers search for on Google.</p>
        </article>
        <article class="incl__card">
          <span class="incl__icon"><svg class="ic" aria-hidden="true"><use href="#i-wrench"/></svg></span>
          <h3>Free website maintenance</h3>
          <p>Updates, fixes and checks handled by our team, so your site keeps working while you run your business.</p>
        </article>
        <article class="incl__card incl__card--wide incl__card--more">
          <h3>Also included</h3>
          <ul class="incl__more">
            <li><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg>Unlimited pages</li>
            <li><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg>Unlimited revisions</li>
            <li><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg>Edits in 24&nbsp;to&nbsp;48 working hours</li>
            <li><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg>Professional development team</li>
            <li><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg>100% ownership in your name</li>
            <li><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg>Free consultation call</li>
          </ul>
          <a class="btn btn--primary magnetic" href="{{ route('contact') }}#contact-form" data-inquiry="pricing"><span class="btn__label">Get the Luxury Website</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow"/></svg></span></a>
        </article>
      </div>
    </div>
  </section>

  <!-- Social Media Management – SMM -->
  <section class="section svc" id="social-media" aria-labelledby="social-title">
    <div class="wrap svc__layout">
      <div class="svc__aside">
        <div class="svc__sticky">
          <p class="svc__price">@if($s = $servicesBySlug['social-media'] ?? null)@if($s->price_prefix)<span class="svc__from">{{ $s->price_prefix }}</span> @endif<strong>${{ $s->priceNumber() }}</strong> a {{ $s->period }}@endif</p>
          <h2 class="h2" id="social-title" data-split>{{ $servicesBySlug['social-media']->detail_title ?? '' }}</h2>
          <p class="lead" data-reveal>{{ $servicesBySlug['social-media']->detail_lead ?? '' }}</p>
          <a class="btn btn--primary magnetic" href="{{ route('contact') }}#contact-form" data-inquiry="social"><span class="btn__label">Get Social Media Management</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow"/></svg></span></a>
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
      </div>
      <div class="svc__main">
        <ul class="svc__items" data-stagger>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-grid"/></svg></span><h3>12 posts every month</h3><p>Designed and written for your brand, published on a steady schedule.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-play"/></svg></span><h3>3 reels a month</h3><p>Short-form videos with captions and hooks made to stop the scroll.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-stack"/></svg></span><h3>Carousel posts</h3><p>Swipeable posts that teach, compare or show off your work slide by slide.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-bulb"/></svg></span><h3>Monthly marketing strategy</h3><p>A clear plan for the month: themes, offers and what each post should achieve.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-trend"/></svg></span><h3>Organic reach growth</h3><p>Timing, hashtags and engagement tactics that grow your audience without paid ads.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-calendar"/></svg></span><h3>Content calendar</h3><p>See the month&rsquo;s posts before they go out, and ask for changes.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-hash"/></svg></span><h3>Captions and hashtags</h3><p>Written in your brand voice and researched for your niche and location.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-pen"/></svg></span><h3>Branded design</h3><p>Every graphic matches your colors and logo, so your feed looks like one brand.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-user"/></svg></span><h3>Profile optimization</h3><p>Bio, highlights, profile image and link set up to turn visitors into followers and inquiries.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-report"/></svg></span><h3>Monthly performance report</h3><p>Reach, followers and engagement, explained in plain English with next month&rsquo;s plan.</p></li>
        </ul>
        <div class="svc__month">
          <h3 class="svc__month-title">How a month works</h3>
          <ol>
            <li><span>01</span><strong>Plan</strong><p>We agree the month&rsquo;s strategy and content calendar with you.</p></li>
            <li><span>02</span><strong>Create</strong><p>We design posts, carousels and reels and write every caption.</p></li>
            <li><span>03</span><strong>Publish</strong><p>We post on schedule on Instagram and Facebook.</p></li>
            <li><span>04</span><strong>Report</strong><p>You get a plain-English report and the plan for next month.</p></li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <!-- Search Engine Optimization – SEO -->
  <section class="section svc" id="seo" aria-labelledby="seo-title">
    <div class="wrap svc__layout">
      <div class="svc__aside">
        <div class="svc__sticky">
          <p class="svc__price">@if($s = $servicesBySlug['seo'] ?? null)@if($s->price_prefix)<span class="svc__from">{{ $s->price_prefix }}</span> @endif<strong>${{ $s->priceNumber() }}</strong> a {{ $s->period }}@endif</p>
          <h2 class="h2" id="seo-title" data-split>{{ $servicesBySlug['seo']->detail_title ?? '' }}</h2>
          <p class="lead" data-reveal>{{ $servicesBySlug['seo']->detail_lead ?? '' }}</p>
          <a class="btn btn--primary magnetic" href="{{ route('contact') }}#contact-form" data-inquiry="seo"><span class="btn__label">Get Search Engine Optimization</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow"/></svg></span></a>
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
      </div>
      <div class="svc__main">
        <ul class="svc__items" data-stagger>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-search"/></svg></span><h3>Keyword research</h3><p>Find the searches your customers actually make, and the ones you can win.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-tag"/></svg></span><h3>Meta tags</h3><p>Titles and descriptions written for every page, so you stand out in search results.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-file"/></svg></span><h3>On-page optimization</h3><p>Headings, content, internal links and image text tuned to your keywords.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-code"/></svg></span><h3>Technical SEO</h3><p>Site speed, mobile checks, sitemap and broken links, checked and fixed.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-pin"/></svg></span><h3>Local SEO</h3><p>Your Google Business Profile optimized, so you show up in Maps and nearby searches.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-layers"/></svg></span><h3>Structured data</h3><p>Schema markup that helps Google show richer results for your business.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-globe"/></svg></span><h3>Google Search Console</h3><p>Set up, connected and watched for errors and new opportunities.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-refresh"/></svg></span><h3>Monthly content updates</h3><p>Pages improved each month based on what people search for.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-target"/></svg></span><h3>Competitor tracking</h3><p>See which keywords your competitors rank for, and close the gap.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-report"/></svg></span><h3>Monthly ranking report</h3><p>Where you rank, what changed and what we&rsquo;re doing next.</p></li>
        </ul>
        <p class="svc__honest"><svg class="ic" aria-hidden="true"><use href="#i-shield"/></svg><span>No one can honestly promise you first place on Google. We promise the work, done properly every month, and a report that shows you the results.</span></p>
        <div class="svc__month">
          <h3 class="svc__month-title">How a month works</h3>
          <ol>
            <li><span>01</span><strong>Research</strong><p>We find and prioritize the keywords that bring you customers.</p></li>
            <li><span>02</span><strong>Optimize</strong><p>We update meta tags, content and structure across your pages.</p></li>
            <li><span>03</span><strong>Fix</strong><p>We resolve technical issues and tune your Google Business Profile.</p></li>
            <li><span>04</span><strong>Report</strong><p>You see your rankings and traffic, and what comes next.</p></li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <!-- Cybersecurity -->
  <section class="section svc" id="security" aria-labelledby="security-title">
    <div class="wrap svc__layout">
      <div class="svc__aside">
        <div class="svc__sticky">
          <p class="svc__price">@if($s = $servicesBySlug['security'] ?? null)@if($s->price_prefix)<span class="svc__from">{{ $s->price_prefix }}</span> @endif<strong>${{ $s->priceNumber() }}</strong> a {{ $s->period }}@endif</p>
          <h2 class="h2" id="security-title" data-split>{{ $servicesBySlug['security']->detail_title ?? '' }}</h2>
          <p class="lead" data-reveal>{{ $servicesBySlug['security']->detail_lead ?? '' }}</p>
          <a class="btn btn--primary magnetic" href="{{ route('contact') }}#contact-form" data-inquiry="security"><span class="btn__label">Get Cybersecurity</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow"/></svg></span></a>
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
      </div>
      <div class="svc__main">
        <ul class="svc__items" data-stagger>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-shield"/></svg></span><h3>Website firewall</h3><p>Blocks malicious traffic, bad bots and known attacks before they reach your site.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-bug"/></svg></span><h3>Malware scanning</h3><p>Regular scans for malicious code, with cleanup if anything turns up.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-cloud"/></svg></span><h3>Regular backups</h3><p>Copies of your website kept safely off-site, ready to restore.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-pulse"/></svg></span><h3>Uptime monitoring</h3><p>We&rsquo;re alerted when your site goes down, and we act on it.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-server"/></svg></span><h3>DDoS protection</h3><p>Floods of fake traffic filtered out, so your site stays online for real customers.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-refresh"/></svg></span><h3>Security patches</h3><p>Server settings, software and code kept patched against new threats.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-lock"/></svg></span><h3>HTTPS and security headers</h3><p>Encrypted connections and hardened browser settings on every page.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-mail"/></svg></span><h3>Spam and bot protection</h3><p>Forms shielded from spam and fake submissions.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-key"/></svg></span><h3>Login protection</h3><p>Strong access rules and lockouts on your website&rsquo;s admin areas.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-report"/></svg></span><h3>Monthly security report</h3><p>What we blocked, scanned and fixed, in plain English.</p></li>
        </ul>
        <div class="svc__month">
          <h3 class="svc__month-title">How a month works</h3>
          <ol>
            <li><span>01</span><strong>Protect</strong><p>Firewall, HTTPS and access rules keep threats out.</p></li>
            <li><span>02</span><strong>Monitor</strong><p>Scans and uptime checks watch your site continuously.</p></li>
            <li><span>03</span><strong>Back up</strong><p>Off-site copies keep your site ready to restore.</p></li>
            <li><span>04</span><strong>Report</strong><p>You get a clear summary of what we stopped and fixed.</p></li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <!-- Mobile Application Development -->
  <section class="section svc" id="mobile-app" aria-labelledby="app-title">
    <div class="wrap svc__layout">
      <div class="svc__aside">
        <div class="svc__sticky">
          <p class="svc__price">@if($s = $servicesBySlug['mobile-app'] ?? null)@if($s->price_prefix)<span class="svc__from">{{ $s->price_prefix }}</span> @endif<strong>${{ $s->priceNumber() }}</strong> a {{ $s->period }}@endif</p>
          <h2 class="h2" id="app-title" data-split>{{ $servicesBySlug['mobile-app']->detail_title ?? '' }}</h2>
          <p class="lead" data-reveal>{{ $servicesBySlug['mobile-app']->detail_lead ?? '' }}</p>
          <a class="btn btn--primary magnetic" href="{{ route('contact') }}#contact-form" data-inquiry="app"><span class="btn__label">Plan your app</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow"/></svg></span></a>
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
      </div>
      <div class="svc__main">
        <ul class="svc__items" data-stagger>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-pen"/></svg></span><h3>Custom app design</h3><p>Every screen designed from scratch for your brand, with no templates.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-mobile"/></svg></span><h3>iPhone and Android</h3><p>One app built for both, so every customer can download it.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-database"/></svg></span><h3>Backend and admin panel</h3><p>Manage users, content, bookings or orders from one dashboard.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-user"/></svg></span><h3>User accounts</h3><p>Sign-up, login and customer profiles, built securely.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-bell"/></svg></span><h3>Push notifications</h3><p>Send offers, reminders and updates straight to customers&rsquo; phones.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-wa"/></svg></span><h3>Website and WhatsApp connection</h3><p>Your app works with your website and your WhatsApp, so nothing gets missed.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-search"/></svg></span><h3>Testing on real devices</h3><p>Checked on a range of phones and screen sizes before release.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-rocket"/></svg></span><h3>App Store and Google Play publishing</h3><p>We prepare your store listings and submit the app for review.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-wrench"/></svg></span><h3>Ongoing updates and maintenance</h3><p>Fixes and updates for new iPhone and Android versions, handled every month.</p></li>
          <li><span class="svc__icon"><svg class="ic" aria-hidden="true"><use href="#i-key"/></svg></span><h3>Store listings in your name</h3><p>Your app and its App Store and Google Play listings are registered to you.</p></li>
        </ul>
        <div class="svc__extras">
          <h3 class="svc__month-title">Features we can add</h3>
          <p>Need more? These are priced by scope and included in your quote before any work starts.</p>
          <ul class="chips">
            <li>Online payments</li>
            <li>Bookings and calendars</li>
            <li>Online ordering</li>
            <li>Loyalty and rewards</li>
            <li>Maps and locations</li>
            <li>In-app chat</li>
            <li>Members&rsquo; content</li>
            <li>Multiple languages</li>
          </ul>
        </div>
        <p class="svc__honest"><svg class="ic" aria-hidden="true"><use href="#i-shield"/></svg><span>$500 a month is the starting price for a focused app with the core features most businesses need. Bigger apps are priced by their features, and you get your monthly price before any work starts. Apple and Google charge their own developer account fees, paid directly by you.</span></p>
        <div class="svc__month">
          <h3 class="svc__month-title">How an app project works</h3>
          <ol>
            <li><span>01</span><strong>Scope</strong><p>On a free call we agree your features and your price.</p></li>
            <li><span>02</span><strong>Design</strong><p>We design every screen and share it with you for approval.</p></li>
            <li><span>03</span><strong>Build</strong><p>We build, connect and test the app on real devices.</p></li>
            <li><span>04</span><strong>Launch</strong><p>We publish to the App Store and Google Play.</p></li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <!-- Questions -->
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
