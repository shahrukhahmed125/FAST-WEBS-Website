@extends('layouts.app')

@section('content')
@php($c = $page->content ?? [])
<main id="main">

  @include('partials.page-hero', ['crumb' => 'Contact'])

  <section class="section contact" id="contact-form" aria-labelledby="form-title">
    <div class="wrap contact__grid">
      <div class="bezel" data-reveal>
        <div class="bezel__core contact__card">
          <h2 class="h3" id="form-title">{{ $c['form_title'] ?? 'Send us a message' }}</h2>
          @if (! empty($c['form_lead']))
          <p class="contact__intro">{{ $c['form_lead'] }}</p>
          @endif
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
                <option>Custom website</option>
                <option>Search Engine Optimization – SEO</option>
                <option>Social Media Management – SMM</option>
                <option>Mobile Application Development</option>
                <option>More than one service</option>
                <option>Not sure yet</option>
              </select>
            </div>
            <div class="field">
              <label for="c-message">Your message</label>
              <textarea id="c-message" name="message" rows="5" maxlength="5000" required data-error="Tell us a little about what you need."></textarea>
              <p class="field__error" id="c-message-error" hidden></p>
            </div>
            <div class="cform__actions">
              <button type="submit" class="btn btn--primary btn--lg"><span class="btn__label">Send message</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow-r"/></svg></span></button>
              <p class="cform__fine">By sending this form you agree to our <a href="{{ route('privacy') }}">Privacy Policy</a>.</p>
            </div>
            <p class="cform__note" role="status" aria-live="polite" data-contact-note></p>
          </form>
        </div>
      </div>

      <aside class="contact__aside" data-reveal>
        <div class="contact__block">
          <h2 class="h3">{{ $c['next_title'] ?? 'What happens next' }}</h2>
          <ol class="nsteps">
            @foreach ($c['next_steps'] ?? [] as $i => $step)
            <li><span class="nsteps__n" aria-hidden="true">{{ $i + 1 }}</span><p>{{ $step }}</p></li>
            @endforeach
          </ol>
        </div>
        <div class="contact__block">
          <h2 class="h3">Other ways to reach us</h2>
          <ul class="clinks">
            <li><a href="mailto:{{ $settings->email }}"><svg class="ic" aria-hidden="true"><use href="#i-mail"/></svg><span>{{ $settings->email }}</span></a></li>
            <li><div class="clinks__address"><svg class="ic" aria-hidden="true"><use href="#i-location"/></svg><span>Falcon AFOHS, New Malir, Karachi, 75070</span></div></li>
            @if ($settings->telUrl())
            <li><a href="{{ $settings->telUrl() }}"><svg class="ic" aria-hidden="true"><use href="#i-phone"/></svg><span>{{ $settings->phone }}</span></a></li>
            @endif
            @if ($settings->whatsappUrl())
            <li><a href="{{ $settings->whatsappUrl() }}" target="_blank" rel="noopener"><svg class="ic" aria-hidden="true"><use href="#i-wa"/></svg><span>WhatsApp us</span></a></li>
            @endif
            <li><a href="{{ route('start') }}"><svg class="ic" aria-hidden="true"><use href="#i-file"/></svg><span>Fill in your website brief yourself</span></a></li>
          </ul>
        </div>
      </aside>
    </div>
  </section>

  @include('partials.faq')

</main>
@endsection
