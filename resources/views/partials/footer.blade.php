<footer class="footer">
  <div class="footer__mark" aria-hidden="true" data-parallax="-0.12"><svg viewBox="0 0 500 500"><use href="#fw-mark"/></svg></div>
  <div class="wrap footer__top">
    <div class="footer__brand">
      <a class="footer__logo" href="{{ route('home') }}"{!! request()->routeIs('home') ? ' aria-current="page"' : '' !!}><img src="{{ $settings->logoUrl() }}" width="499" height="133" alt="{{ $settings->company_name }}" loading="lazy"></a>
      <p>{{ $settings->footer_text }}</p>
      <a class="btn btn--primary btn--sm magnetic" href="{{ route('contact') }}#contact-form" data-inquiry="consult"><span class="btn__label">Book a free call</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-calendar"/></svg></span></a>
    </div>
    <nav class="footer__nav" aria-label="Footer">
      <div class="footer__col">
        <h2 class="footer__title">Explore</h2>
        <ul>
          <li><a href="{{ route('home') }}"{!! request()->routeIs('home') ? ' aria-current="page"' : '' !!}>Home</a></li>
          <li><a href="{{ route('services') }}"{!! request()->routeIs('services') ? ' aria-current="page"' : '' !!}>Services</a></li>
          <li><a href="{{ route('how-it-works') }}"{!! request()->routeIs('how-it-works') ? ' aria-current="page"' : '' !!}>How It Works</a></li>
          <li><a href="{{ route('pricing') }}"{!! request()->routeIs('pricing') ? ' aria-current="page"' : '' !!}>Pricing</a></li>
          <li><a href="{{ route('compare') }}"{!! request()->routeIs('compare') ? ' aria-current="page"' : '' !!}>Compare</a></li>
          <li><a href="{{ route('about') }}"{!! request()->routeIs('about') ? ' aria-current="page"' : '' !!}>About</a></li>
        </ul>
      </div>
      <div class="footer__col">
        <h2 class="footer__title">Get started</h2>
        <ul>
          <li><a href="{{ route('contact') }}"{!! request()->routeIs('contact') ? ' aria-current="page"' : '' !!}>Contact</a></li>
          <li><a href="{{ route('start') }}"{!! request()->routeIs('start') ? ' aria-current="page"' : '' !!}>Send your brief</a></li>
          <li><a href="{{ route('privacy') }}"{!! request()->routeIs('privacy') ? ' aria-current="page"' : '' !!}>Privacy Policy</a></li>
          <li><a href="{{ route('terms') }}"{!! request()->routeIs('terms') ? ' aria-current="page"' : '' !!}>Terms of Service</a></li>
        </ul>
      </div>
      <div class="footer__col">
        <h2 class="footer__title">Talk to us</h2>
        <ul class="footer__contact">
          <li><a href="{{ route('contact') }}#contact-form" data-inquiry="general"><svg class="ic" aria-hidden="true"><use href="#i-chat"/></svg><span>Send us a message</span></a></li>
          <li><a href="mailto:{{ $settings->email }}"><svg class="ic" aria-hidden="true"><use href="#i-mail"/></svg><span>{{ $settings->email }}</span></a></li>
          <li><a href="{{ route('contact') }}" data-tel{!! request()->routeIs('contact') ? ' aria-current="page"' : '' !!}><svg class="ic" aria-hidden="true"><use href="#i-phone"/></svg><span data-phone>Call us</span></a></li>
        </ul>
      </div>
    </nav>
  </div>
  <div class="wrap footer__bottom">
    <p>&copy;&nbsp;<span data-year>{{ date('Y') }}</span> {{ $settings->company_name }}. All rights reserved. <button type="button" class="textlink footer__motion" data-motion-toggle>Pause animations</button></p>
    <p class="footer__credit">Designed &amp; Developed with <svg class="ic ic--heart" aria-hidden="true"><use href="#i-heart"/></svg><span class="sr-only">love</span> by FAST WEBS</p>
  </div>
</footer>
<dialog class="inquiry" id="inquiry" aria-labelledby="inquiry-title" data-inquiry-dialog>
  <div class="inquiry__panel">
    <button class="inquiry__close" type="button" aria-label="Close the form" data-inquiry-close><svg class="ic" aria-hidden="true"><use href="#i-x"/></svg></button>
    <div class="inquiry__view" data-inquiry-view="form">
      <p class="inquiry__eyebrow"><svg class="ic" aria-hidden="true"><use href="#i-bolt"/></svg>Free consultation, no obligation</p>
      <h2 class="inquiry__title" id="inquiry-title" data-inquiry-title>Book your free call</h2>
      <p class="inquiry__intro">Tell us a little about you and your business. Our team will get back to you by email or phone.</p>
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
            <option>Luxury Website</option>
            <option>Online store</option>
            <option>Social Media Management – SMM</option>
            <option>Search Engine Optimization – SEO</option>
            <option>Cybersecurity</option>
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
          <button type="submit" class="btn btn--primary btn--lg" data-inquiry-submit><span class="btn__label">Send my request</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow"/></svg></span></button>
          <p class="inquiry__fine">By sending this form you agree to our <a href="{{ route('privacy') }}"{!! request()->routeIs('privacy') ? ' aria-current="page"' : '' !!}>Privacy Policy</a>.</p>
        </div>
        <p class="inquiry__status" role="status" aria-live="polite" data-inquiry-status></p>
      </form>
    </div>
    <div class="inquiry__view inquiry__done" data-inquiry-view="done" hidden tabindex="-1">
      <span class="inquiry__done-icon" aria-hidden="true"><svg class="ic"><use href="#i-check"/></svg></span>
      <h2 class="inquiry__title" id="inquiry-done-title">Thank you. Your request is in.</h2>
      <p>Our team will get back to you at <strong data-inquiry-done-email>your email</strong> to arrange your free call.</p>
      <button class="btn btn--ghost" type="button" data-inquiry-close><span class="btn__label">Close</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-x"/></svg></span></button>
    </div>
  </div>
</dialog>
<a class="wa-float" href="{{ route('contact') }}#contact-form" data-wa="general" aria-label="Chat with FAST WEBS on WhatsApp"><svg class="ic" aria-hidden="true"><use href="#i-wa"/></svg><span class="wa-float__tip" aria-hidden="true">Chat with us</span></a>
