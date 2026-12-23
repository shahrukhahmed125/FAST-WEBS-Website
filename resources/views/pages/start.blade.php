@extends('layouts.app')

@section('body_class', 'page-start')

@section('content')
@php($c = $page->content ?? [])
<main id="main">

  @include('partials.page-hero', ['crumb' => 'Website brief'])

  <section class="section brief-section" aria-labelledby="brief-title">
    <div class="wrap brief__layout">
      <div class="brief bezel" data-brief>
        <div class="bezel__core brief__core">
          <h2 class="sr-only" id="brief-title">{{ $c['brief_title'] ?? 'Website brief questionnaire' }}</h2>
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
              <p class="brief__review-intro">Here&rsquo;s what we&rsquo;ll receive. Use Edit on any section to change it, then send your brief.</p>
              <div class="brief__preview" data-brief-preview></div>
              <div class="brief__send">
                <button type="button" class="btn btn--primary btn--lg" data-brief-submit><span class="btn__label">Send my brief</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow-r"/></svg></span></button>
              </div>
              <p class="brief__error" role="alert" data-brief-error hidden></p>
              <p class="brief__fine">Your answers go straight to our team, and your <span class="nw">48-hour</span> clock starts when they reach us.</p>
            </div>

            <div class="brief__nav">
              <button type="button" class="btn btn--ghost" data-brief-back hidden><span class="btn__label">Back</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow-l"/></svg></span></button>
              <button type="button" class="btn btn--primary" data-brief-next><span class="btn__label" data-next-label>Continue</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow-r"/></svg></span></button>
            </div>
          </form>

          <div class="brief__done" data-brief-done hidden tabindex="-1">
            <span class="brief__done-icon" aria-hidden="true"><svg class="ic"><use href="#i-check"/></svg></span>
            <h3>Your brief is with our team</h3>
            <p>Thank you. Your answers reached us and your <span class="nw">48-hour</span> clock has started. We&rsquo;ll be in touch at <strong data-done-email>your email</strong>.</p>
            <div class="brief__done-actions">
              <button type="button" class="btn btn--ghost" data-brief-new><span class="btn__label">Start a new brief</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-refresh"/></svg></span></button>
            </div>
          </div>

          <p class="brief__saved" data-brief-saved>Your answers save on this device as you type, so you can stop and come back later. <button type="button" class="textlink" data-brief-clear>Clear the form</button></p>
        </div>
      </div>

      <div class="brief__aside">
        <div class="brief__sticky">
          <h2 class="brief__aside-title">{{ $c['next_title'] ?? 'What happens next' }}</h2>
          <ol class="nsteps">
            <li><span class="nsteps__n" aria-hidden="true">1</span><p><strong>You send your brief.</strong> Your 48-hour clock starts when it reaches us.</p></li>
            <li><span class="nsteps__n" aria-hidden="true">2</span><p><strong>We build your website</strong> in the first 24 hours and send you a preview.</p></li>
            <li><span class="nsteps__n" aria-hidden="true">3</span><p><strong>Your website goes live</strong> within 48 hours of your brief.</p></li>
          </ol>
          <p class="brief__eta"><svg class="ic" aria-hidden="true"><use href="#i-clock"/></svg><span>Send it today, live by <strong data-golive>this time in two days</strong></span></p>
          <p class="brief__aside-note">Rather fill it in together? <a href="{{ route('contact') }}#contact-form" data-inquiry="consult">Book a call</a> and we&rsquo;ll do it with you.</p>
        </div>
      </div>
    </div>
  </section>

</main>
@endsection
