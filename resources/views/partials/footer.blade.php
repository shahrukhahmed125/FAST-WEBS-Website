<footer class="footer is-dark" data-footer>
  <div class="wrap footer__inner" data-footer-inner>
  <p class="footer__statement" aria-hidden="true">Built in 48 hours.<span class="lux">Looked after for good.</span></p>
  </div>
  <div class="wrap footer__top">
    <div class="footer__brand">
      <a class="logo footer__logo" href="{{ route('home') }}" aria-label="{{ $settings->company_name }} home"{!! request()->routeIs('home') ? ' aria-current="page"' : '' !!}>@include('partials.logo')</a>
      <p>{{ $settings->footer_text }}</p>
    </div>
    <nav class="footer__nav" aria-label="Footer">
      <div class="footer__col">
        <h2 class="footer__title">Explore</h2>
        <ul>
          @foreach ([['work', 'Our work'], ['services', 'Services'], ['pricing', 'Pricing'], ['how-it-works', 'How it works'], ['compare', 'Compare'], ['about', 'About']] as [$route, $label])
          <li><a href="{{ route($route) }}"{!! request()->routeIs($route) ? ' aria-current="page"' : '' !!}>{{ $label }}</a></li>
          @endforeach
        </ul>
      </div>
      <div class="footer__col">
        <h2 class="footer__title">Get started</h2>
        <ul>
          <li><a href="{{ route('contact') }}#contact-form" data-inquiry="consult">Book a call</a></li>
          <li><a href="{{ route('start') }}"{!! request()->routeIs('start') ? ' aria-current="page"' : '' !!}>Website brief</a></li>
          <li><a href="{{ route('contact') }}"{!! request()->routeIs('contact') ? ' aria-current="page"' : '' !!}>Contact</a></li>
          <li><a href="{{ route('privacy') }}"{!! request()->routeIs('privacy') ? ' aria-current="page"' : '' !!}>Privacy Policy</a></li>
          <li><a href="{{ route('terms') }}"{!! request()->routeIs('terms') ? ' aria-current="page"' : '' !!}>Terms of Service</a></li>
        </ul>
      </div>
      <div class="footer__col">
        <h2 class="footer__title">Talk to us</h2>
        <ul class="footer__contact">
          <li><a href="mailto:{{ $settings->email }}"><svg class="ic" aria-hidden="true"><use href="#i-mail"/></svg><span>{{ $settings->email }}</span></a></li>
          @if ($settings->telUrl())
          <li><a href="{{ $settings->telUrl() }}"><svg class="ic" aria-hidden="true"><use href="#i-phone"/></svg><span>{{ $settings->phone }}</span></a></li>
          @endif
          @if ($settings->whatsappUrl())
          <li><a href="{{ $settings->whatsappUrl() }}" target="_blank" rel="noopener"><svg class="ic" aria-hidden="true"><use href="#i-wa"/></svg><span>WhatsApp us</span></a></li>
          @endif
          <li><a href="{{ route('contact') }}#contact-form" data-inquiry="general"><svg class="ic" aria-hidden="true"><use href="#i-chat"/></svg><span>Send us a message</span></a></li>
          <li><span class="footer__address"><svg class="ic" aria-hidden="true"><use href="#i-location"/></svg><span>Falcon AFOHS, New Malir, Karachi, 75070</span></span></li>
        </ul>
      </div>
    </nav>
  </div>
  <div class="wrap footer__bottom">
    <p>&copy;&nbsp;{{ date('Y') }} {{ $settings->company_name }}. All rights reserved.</p>
    <p class="footer__credit">Designed &amp; Developed with <svg class="ic ic--heart" aria-hidden="true"><use href="#i-heart"/></svg><span class="sr-only">love</span> by FAST WEBS</p>
  </div>
</footer>
<dialog class="inquiry" id="inquiry" aria-labelledby="inquiry-title" data-inquiry-dialog>
  <div class="inquiry__panel">
    <button class="inquiry__close" type="button" aria-label="Close the form" data-inquiry-close><svg class="ic" aria-hidden="true"><use href="#i-x"/></svg></button>
    <div class="inquiry__view" data-inquiry-view="form">
      <p class="inquiry__eyebrow">Free, no obligation</p>
      <h2 class="inquiry__title" id="inquiry-title" data-inquiry-title>Book your call</h2>
      <p class="inquiry__intro">Tell us a little about your business. We&rsquo;ll reply by email to arrange a time that suits you.</p>
      <form class="inquiry__form" action="{{ route('inquiry.store') }}" method="post" novalidate data-inquiry-form>
        @csrf
        <input type="hidden" name="form" value="Website inquiry">
        <input type="hidden" name="page" value="">
        <input type="hidden" name="cta" value="">
        <div hidden><label for="q-website">Leave this empty</label><input id="q-website" name="company_website" type="text" tabindex="-1" autocomplete="off"></div>
        <div class="field-row">
          <div class="field">
            <label for="q-name">Your name</label>
            <input id="q-name" name="name" type="text" autocomplete="name" maxlength="100" required data-error="Enter your name.">
            <p class="field__error" id="q-name-error" hidden></p>
          </div>
          <div class="field">
            <label for="q-business">Business name <span class="field__opt">Optional</span></label>
            <input id="q-business" name="business" type="text" autocomplete="organization" maxlength="120">
          </div>
        </div>
        <div class="field-row">
          <div class="field">
            <label for="q-email">Email address</label>
            <input id="q-email" name="email" type="email" autocomplete="email" inputmode="email" spellcheck="false" autocapitalize="off" maxlength="150" required data-error="Enter an email address like name@business.com.">
            <p class="field__error" id="q-email-error" hidden></p>
          </div>
          <div class="field">
            <label for="q-phone">Phone or WhatsApp <span class="field__opt">Optional</span></label>
            <input id="q-phone" name="phone" type="tel" autocomplete="tel" inputmode="tel" maxlength="40" data-error="Enter your number with the country code, like +1 555 123 4567.">
            <p class="field__error" id="q-phone-error" hidden></p>
          </div>
        </div>
        <div class="field">
          <label for="q-service">I&rsquo;m interested in</label>
          <select id="q-service" name="service">
            <option>Custom website</option>
            <option>Search Engine Optimization – SEO</option>
            <option>Social Media Management – SMM</option>
            <option>Mobile Application Development</option>
            <option>More than one service</option>
            <option>Not sure yet</option>
          </select>
        </div>
        <div class="field">
          <label for="q-message">Anything we should know? <span class="field__opt">Optional</span></label>
          <textarea id="q-message" name="message" rows="3" maxlength="5000"></textarea>
        </div>
        <div class="inquiry__actions">
          <button type="submit" class="btn btn--primary btn--lg" data-inquiry-submit><span class="btn__label">Send my request</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow-r"/></svg></span></button>
          <p class="inquiry__fine">By sending this form you agree to our <a href="{{ route('privacy') }}">Privacy Policy</a>.</p>
        </div>
        <p class="inquiry__status" role="status" aria-live="polite" data-inquiry-status></p>
      </form>
    </div>
    <div class="inquiry__view inquiry__done" data-inquiry-view="done" hidden tabindex="-1">
      <span class="inquiry__done-icon" aria-hidden="true"><svg class="ic"><use href="#i-check"/></svg></span>
      <h2 class="inquiry__title" id="inquiry-done-title">Thank you. Your request is in.</h2>
      <p>We&rsquo;ll reply to <strong data-inquiry-done-email>your email</strong> to arrange your call.</p>
      <button class="btn btn--ghost" type="button" data-inquiry-close><span class="btn__label">Close</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-x"/></svg></span></button>
    </div>
  </div>
</dialog>
@if ($settings->whatsappUrl())
<a class="wa-float" href="{{ $settings->whatsappUrl() }}" target="_blank" rel="noopener" aria-label="Chat with FAST WEBS on WhatsApp"><svg class="ic" aria-hidden="true"><use href="#i-wa"/></svg></a>
@endif
