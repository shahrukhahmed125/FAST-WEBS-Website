@extends('layouts.app')

@section('body_class', 'page-start')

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
      "name": "Send your brief",
      "item": "https://fastwebs.us/start"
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
      <nav class="crumbs" aria-label="Breadcrumb" data-intro="1"><ol><li><a href="{{ route('home') }}">Home</a></li><li aria-current="page">Send your brief</li></ol></nav>
      <h1 class="page-hero__title" id="page-title" data-split data-intro="2">{{ $page->hero_title }}@if($page->hero_accent)@if($page->hero_accent_break)<br>@endif <em class="lux">{{ $page->hero_accent }}</em>@endif</h1>
      <p class="lead" data-intro="3">{{ $page->hero_lead }}</p>
    </div>
  </section>

  <section class="section brief-section" aria-labelledby="brief-title">
    <div class="wrap brief__layout">
      <div class="brief bezel" data-brief>
        <div class="bezel__core brief__core">
          <h2 class="sr-only" id="brief-title">{{ $c['brief_title'] ?? '' }}</h2>
          <div class="brief__progress" aria-hidden="true"><span data-brief-bar></span></div>
          @include('partials.questionnaire.indicator')

          <noscript><p class="brief__noscript">This questionnaire needs JavaScript to send. You can also email your answers to <a href="mailto:{{ $settings->email }}?subject=Website%20brief">{{ $settings->email }}</a>.</p></noscript>

          <form class="brief__form" action="{{ route('inquiry.store') }}" method="post" novalidate data-brief-form>
            @csrf
            <div hidden><label for="b-website">Leave this empty</label><input id="b-website" name="company_website" type="text" tabindex="-1" autocomplete="off"></div>
            <p class="brief__key">Only questions marked <span class="field__req">Required</span> must be answered. The more you tell us, the better your website will fit your business.</p>

            @include('partials.questionnaire.steps')

            <div class="brief__step brief__review" data-step="11" data-step-name="Review" hidden>
              <h3 class="brief__legend">Check your answers</h3>
              <p class="brief__review-intro">Here&rsquo;s what we&rsquo;ll receive. Use Edit on any section to change it, then send your questionnaire.</p>
              <div class="brief__preview" data-brief-preview></div>
              <div class="brief__send">
                <button type="button" class="btn btn--primary btn--lg magnetic" data-brief-submit><span class="btn__label">Send my questionnaire</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow"/></svg></span></button>
              </div>
              <p class="brief__error" role="alert" data-brief-error hidden></p>
              <p class="brief__fine">Your answers go straight to our team, and your <span class="nw">48-hour</span> clock starts the moment they arrive.</p>
            </div>

            <div class="brief__nav">
              <button type="button" class="btn btn--ghost" data-brief-back hidden><span class="btn__label">Back</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow-l"/></svg></span></button>
              <button type="button" class="btn btn--primary magnetic" data-brief-next><span class="btn__label" data-next-label>Continue</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow-r"/></svg></span></button>
            </div>
          </form>

          <div class="brief__done" data-brief-done hidden tabindex="-1">
            <span class="brief__done-icon" aria-hidden="true"><svg class="ic"><use href="#i-check"/></svg></span>
            <h3>Your questionnaire is with our team</h3>
            <p>Thank you. Your answers reached us and your <span class="nw">48-hour</span> clock has started. We&rsquo;ll be in touch at <strong data-done-email>your email</strong>.</p>
            <div class="brief__done-actions">
              <button type="button" class="btn btn--ghost" data-brief-new><span class="btn__label">Start a new questionnaire</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-refresh"/></svg></span></button>
            </div>
          </div>

          <p class="brief__saved" data-brief-saved>Your answers save on this device as you type, so you can stop and come back later. <button type="button" class="textlink" data-brief-clear>Clear the form</button></p>
        </div>
      </div>

      <div class="brief__aside">
        <div class="brief__sticky">
          <h2 class="brief__aside-title" id="next-title">{{ $c['next_title'] ?? '' }}</h2>
          <ol class="next-steps">
            <li><span>1</span><p><strong>You answer the questionnaire</strong>, in about 20 minutes.</p></li>
            <li><span>2</span><p><strong>We research your market</strong>: your competitors and the leading websites in your niche.</p></li>
            <li><span>3</span><p><strong>Your website goes live</strong> within 48 hours of your answers reaching us.</p></li>
          </ol>
          <p class="brief__eta"><svg class="ic" aria-hidden="true"><use href="#i-bolt"/></svg><span>Send it today, live by <strong data-golive>in 48 hours</strong></span></p>
          <p class="brief__aside-note">No free call yet? <a href="{{ route('contact') }}#contact-form" data-inquiry="consult">Book it here</a> first, or start the questionnaire and we&rsquo;ll take it from there.</p>
        </div>
      </div>
    </div>
  </section>

</main>
@endsection
