@extends('layouts.app')

@section('body_class', 'page-contact')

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
          "name": "Contact",
          "item": "https://fastwebs.us/contact"
        }
      ]
    },
    {
      "@type": "ContactPage",
      "name": "Contact FAST WEBS",
      "url": "https://fastwebs.us/contact",
      "mainEntity": {
        "@type": "Organization",
        "name": "FAST WEBS",
        "url": "https://fastwebs.us/",
        "email": "info@fastwebs.us",
        "contactPoint": {
          "@type": "ContactPoint",
          "contactType": "sales",
          "email": "info@fastwebs.us",
          "availableLanguage": [
            "English"
          ],
          "areaServed": "Worldwide"
        }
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

  <section class="page-hero page-hero--compact" aria-labelledby="page-title">
    <div class="page-hero__bg" aria-hidden="true">
      <div class="hero__beam hero__beam--a" data-parallax="-0.12"></div>
      <div class="page-hero__mark" data-parallax="-0.18"><svg viewBox="0 0 500 500"><use href="#fw-mark"/></svg></div>
    </div>
    <div class="wrap page-hero__inner">
      <nav class="crumbs" aria-label="Breadcrumb" data-intro="1"><ol><li><a href="{{ route('home') }}">Home</a></li><li aria-current="page">Contact</li></ol></nav>
      <h1 class="page-hero__title" id="page-title" data-split data-intro="2">{{ $page->hero_title }}@if($page->hero_accent)@if($page->hero_accent_break)<br>@endif <em class="lux">{{ $page->hero_accent }}</em>@endif</h1>
      <p class="lead" data-intro="3">{{ $page->hero_lead }}</p>
    </div>
  </section>

  <section class="section contact-section" aria-labelledby="ways-title">
    <div class="wrap contact__layout">
      <div class="contact__ways">
        <h2 class="sr-only" id="ways-title">{{ $c['ways_title'] ?? '' }}</h2>
        <noscript><p class="contact__noscript">The call button needs JavaScript. You can always email us at <a href="mailto:{{ $settings->email }}">{{ $settings->email }}</a>.</p></noscript>
        <ul class="ccards" data-stagger>
          <li>
            <a class="ccard ccard--form" href="#contact-form">
              <span class="ccard__icon"><svg class="ic" aria-hidden="true"><use href="#i-calendar"/></svg></span>
              <span class="ccard__body"><span class="ccard__title">Book a free call</span><span class="ccard__value">Send a short request</span><span class="ccard__hint">The fastest way to book. We reply by email or phone</span></span>
              <span class="ccard__go" aria-hidden="true"><svg class="ic"><use href="#i-arrow"/></svg></span>
            </a>
          </li>
          <li>
            <a class="ccard" href="mailto:{{ $settings->email }}?subject=Website%20inquiry">
              <span class="ccard__icon"><svg class="ic" aria-hidden="true"><use href="#i-mail"/></svg></span>
              <span class="ccard__body"><span class="ccard__title">Email</span><span class="ccard__value">{{ $settings->email }}</span><span class="ccard__hint">Prefer writing? We reply by email</span></span>
              <span class="ccard__go" aria-hidden="true"><svg class="ic"><use href="#i-arrow"/></svg></span>
            </a>
          </li>
          <li>
            <a class="ccard" href="{{ route('contact') }}" data-tel>
              <span class="ccard__icon"><svg class="ic" aria-hidden="true"><use href="#i-phone"/></svg></span>
              <span class="ccard__body"><span class="ccard__title">Call</span><span class="ccard__value" data-phone>Call us</span><span class="ccard__hint">Speak to the team directly</span></span>
              <span class="ccard__go" aria-hidden="true"><svg class="ic"><use href="#i-arrow"/></svg></span>
            </a>
          </li>
        </ul>
        <div class="timezones" data-timezones>
          <p class="timezones__item"><span class="timezones__label">Your time</span><span class="timezones__time" data-tz-local>--:--</span><span class="timezones__zone" data-tz-local-name></span></p>
          <p class="timezones__item"><span class="timezones__label">Our studio</span><span class="timezones__time" data-tz-studio>--:--</span><span class="timezones__zone">Pakistan</span></p>
        </div>
      </div>

      <div class="contact__form bezel" id="contact-form" data-reveal>
        <div class="bezel__core contact__core">
          <h2 class="contact__title">{{ $c['form_title'] ?? '' }}</h2>
          <p class="contact__intro">{{ $c['form_lead'] ?? '' }}</p>
          <form class="cform" action="{{ route('inquiry.store') }}" method="post" novalidate data-contact-form>
            @csrf
            <input type="hidden" name="form" value="Contact form">
            <input type="hidden" name="page" value="Contact page">
            <div hidden><label for="c-website">Leave this empty</label><input id="c-website" name="company_website" type="text" tabindex="-1" autocomplete="off"></div>
            <div class="field">
              <label for="c-name">Your name</label>
              <input id="c-name" name="name" type="text" autocomplete="name" maxlength="100" required data-error="Enter your name.">
              <p class="field__error" id="c-name-error" hidden></p>
            </div>
            <div class="field-row">
              <div class="field">
                <label for="c-email">Email address</label>
                <input id="c-email" name="email" type="email" autocomplete="email" inputmode="email" spellcheck="false" autocapitalize="off" maxlength="150" required data-error="Enter an email address like name@business.com.">
                <p class="field__error" id="c-email-error" hidden></p>
              </div>
              <div class="field">
                <label for="c-phone">Phone or WhatsApp <span class="field__opt">Optional</span></label>
                <input id="c-phone" name="phone" type="tel" autocomplete="tel" inputmode="tel" maxlength="40" data-error="Enter your number with the country code, like +1 555 123 4567.">
                <p class="field__error" id="c-phone-error" hidden></p>
              </div>
            </div>
            <div class="field-row">
              <div class="field">
                <label for="c-business">Business name <span class="field__opt">Optional</span></label>
                <input id="c-business" name="business" type="text" autocomplete="organization" maxlength="120">
              </div>
              <div class="field">
                <label for="c-time">Best time for a call</label>
                <select id="c-time" name="time">
                  <option>Morning</option>
                  <option>Afternoon</option>
                  <option>Evening</option>
                  <option selected>Any time</option>
                </select>
              </div>
            </div>
            <div class="field">
              <label for="c-interest">I&rsquo;m interested in</label>
              <select id="c-interest" name="interest">
                <option>Luxury Website</option>
                <option>Online store</option>
                <option>Social Media Management – SMM</option>
                <option>Search Engine Optimization – SEO</option>
                <option>Cybersecurity</option>
                <option>Mobile Application Development</option>
                <option>More than one service</option>
                <option selected>Not sure yet</option>
              </select>
            </div>
            <div class="field">
              <label for="c-message">How can we help?</label>
              <textarea id="c-message" name="message" rows="4" maxlength="5000" required data-error="Tell us a little about what you need."></textarea>
              <p class="field__error" id="c-message-error" hidden></p>
            </div>
            <div class="cform__actions">
              <button type="submit" class="btn btn--primary btn--lg magnetic"><span class="btn__label">Send message</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow"/></svg></span></button>
            </div>
            <p class="cform__fine">By sending this form you agree to our <a href="{{ route('privacy') }}">Privacy Policy</a>.</p>
            <p class="cform__note" role="status" aria-live="polite" data-contact-note></p>
          </form>
        </div>
      </div>
    </div>
  </section>

  <section class="section faq" id="faq" aria-labelledby="faq-title">
    <div class="wrap faq__layout">
      <div class="faq__intro">
        <h2 class="h2" id="faq-title" data-split>{{ $c['faq_title'] ?? '' }}</h2>
        <p class="lead" data-reveal>{!! $c['faq_lead'] ?? '' !!}</p>
      </div>
      <div class="faq__list" data-stagger>
        @include('partials.faq-list')
      </div>
    </div>
  </section>

</main>
@endsection
