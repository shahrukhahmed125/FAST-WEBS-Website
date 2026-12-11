<a class="skip" href="#main">Skip to content</a>
<div class="progress" aria-hidden="true"><span></span></div>
<div class="glow-cursor" aria-hidden="true"></div>
<div class="cursor" aria-hidden="true"><span class="cursor__ring"></span><span class="cursor__label"></span></div>
<div class="curtain" aria-hidden="true">
  <div class="curtain__inner">
    <svg class="curtain__mark" viewBox="0 0 500 500"><path class="curtain__draw" pathLength="1" d="M416.8 3.5Q443.9-9.3 427.2 15.7L301.3 204.2 360 330.7Q373.5 359.7 344.6 373.3L83.2 496.5Q56.1 509.3 72.8 484.3L198.7 295.8 140 169.3Q126.5 140.3 155.4 126.7Z"/><use class="curtain__fill" href="#fw-mark"/></svg>
    <span class="curtain__word">FAST WEBS</span>
    <span class="curtain__bar"><i></i></span>
  </div>
</div>
<header class="nav" data-nav>
  <div class="nav__inner">
    <a class="nav__logo" href="{{ route('home') }}"{!! request()->routeIs('home') ? ' aria-current="page"' : '' !!}><img src="{{ $settings->logoUrl() }}" width="499" height="133" alt="{{ $settings->company_name }}"></a>
    <nav class="nav__links" aria-label="Main">
      <ul>
        <li><a class="nav__link" href="{{ route('services') }}"{!! request()->routeIs('services') ? ' aria-current="page"' : '' !!}>Services</a></li>
        <li><a class="nav__link" href="{{ route('how-it-works') }}"{!! request()->routeIs('how-it-works') ? ' aria-current="page"' : '' !!}>How It Works</a></li>
        <li><a class="nav__link" href="{{ route('pricing') }}"{!! request()->routeIs('pricing') ? ' aria-current="page"' : '' !!}>Pricing</a></li>
        <li><a class="nav__link" href="{{ route('compare') }}"{!! request()->routeIs('compare') ? ' aria-current="page"' : '' !!}>Compare</a></li>
        <li><a class="nav__link" href="{{ route('about') }}"{!! request()->routeIs('about') ? ' aria-current="page"' : '' !!}>About</a></li>
      </ul>
    </nav>
    <div class="nav__actions">
      <a class="btn btn--primary btn--sm magnetic" href="{{ route('contact') }}#contact-form" data-inquiry="consult"><span class="btn__label">Book a free call</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-calendar"/></svg></span></a>
      <button class="nav__burger" type="button" aria-expanded="false" aria-controls="menu" aria-label="Open menu"><span></span><span></span></button>
    </div>
  </div>
</header>
<div class="menu" id="menu" inert>
  <div class="menu__inner">
    <nav class="menu__nav" aria-label="Mobile">
      <ul>
        <li><a href="{{ route('home') }}"{!! request()->routeIs('home') ? ' aria-current="page"' : '' !!}>Home</a></li>
        <li><a href="{{ route('services') }}"{!! request()->routeIs('services') ? ' aria-current="page"' : '' !!}>Services</a></li>
        <li><a href="{{ route('how-it-works') }}"{!! request()->routeIs('how-it-works') ? ' aria-current="page"' : '' !!}>How It Works</a></li>
        <li><a href="{{ route('pricing') }}"{!! request()->routeIs('pricing') ? ' aria-current="page"' : '' !!}>Pricing</a></li>
        <li><a href="{{ route('compare') }}"{!! request()->routeIs('compare') ? ' aria-current="page"' : '' !!}>Compare</a></li>
        <li><a href="{{ route('about') }}"{!! request()->routeIs('about') ? ' aria-current="page"' : '' !!}>About</a></li>
        <li><a href="{{ route('contact') }}"{!! request()->routeIs('contact') ? ' aria-current="page"' : '' !!}>Contact</a></li>
      </ul>
    </nav>
    <div class="menu__foot">
      <a class="btn btn--primary" href="{{ route('contact') }}#contact-form" data-inquiry="consult"><span class="btn__label">Book a free call</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-calendar"/></svg></span></a>
      <a class="btn btn--ghost" href="{{ route('start') }}"><span class="btn__label">Send your brief</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-file"/></svg></span></a>
      <p class="menu__contact"><a href="mailto:{{ $settings->email }}">{{ $settings->email }}</a><a href="{{ route('contact') }}" data-tel{!! request()->routeIs('contact') ? ' aria-current="page"' : '' !!}><span data-phone>Call us</span></a></p>
    </div>
  </div>
</div>
