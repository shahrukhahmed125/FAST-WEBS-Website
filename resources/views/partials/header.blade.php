@php
    $navLinks = [
        ['work', 'Work'],
        ['services', 'Services'],
        ['pricing', 'Pricing'],
        ['how-it-works', 'How it works'],
        ['about', 'About'],
    ];
@endphp
<a class="skip" href="#main">Skip to content</a>
<header class="nav" data-nav>
  <div class="nav__island">
    <a class="logo nav__logo" href="{{ route('home') }}" aria-label="{{ $settings->company_name }} home"{!! request()->routeIs('home') ? ' aria-current="page"' : '' !!}>@include('partials.logo')</a>
    <nav class="nav__links" aria-label="Main">
      <ul>
        @foreach ($navLinks as [$route, $label])
        <li><a href="{{ route($route) }}"{!! request()->routeIs($route) ? ' aria-current="page"' : '' !!}>{{ $label }}</a></li>
        @endforeach
      </ul>
    </nav>
    <a class="btn btn--primary btn--sm nav__cta" href="{{ route('contact') }}#contact-form" data-inquiry="consult"><span class="btn__label">Book a call</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow-r"/></svg></span></a>
    <button class="nav__burger" type="button" aria-expanded="false" aria-controls="menu" data-menu-toggle><span class="sr-only" data-menu-label>Open the menu</span><span class="nav__bars" aria-hidden="true"><i></i><i></i></span></button>
  </div>
</header>
<div class="menu" id="menu" data-menu hidden>
  <nav class="menu__nav" aria-label="Menu">
    <ul class="menu__links">
      <li style="--i:0"><a href="{{ route('home') }}"{!! request()->routeIs('home') ? ' aria-current="page"' : '' !!}>Home</a></li>
      @foreach ($navLinks as $i => [$route, $label])
      <li style="--i:{{ $i + 1 }}"><a href="{{ route($route) }}"{!! request()->routeIs($route) ? ' aria-current="page"' : '' !!}>{{ $label }}</a></li>
      @endforeach
      <li style="--i:6"><a href="{{ route('contact') }}"{!! request()->routeIs('contact') ? ' aria-current="page"' : '' !!}>Contact</a></li>
    </ul>
  </nav>
  <div class="menu__foot">
    <a class="btn btn--primary btn--lg" href="{{ route('contact') }}#contact-form" data-inquiry="consult"><span class="btn__label">Book a call</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow-r"/></svg></span></a>
    <p class="menu__contact">
      <a href="mailto:{{ $settings->email }}">{{ $settings->email }}</a>
      @if ($settings->telUrl())<a href="{{ $settings->telUrl() }}">{{ $settings->phone }}</a>@endif
    </p>
  </div>
</div>
