{{-- Buying the website outright: the key turns as the section arrives. Reads the own_* keys from the page content. --}}
<section class="section own" aria-labelledby="own-title" data-own>
  <div class="wrap own__grid">
    <div class="own__key" aria-hidden="true">
      <svg viewBox="0 0 320 320">
        <circle class="own__lock" cx="160" cy="160" r="150"/>
        <circle class="own__lock own__lock--in" cx="160" cy="160" r="118"/>
        <g class="own__key-body" data-key>
          <circle cx="160" cy="104" r="46"/><circle class="own__key-hole" cx="160" cy="104" r="15"/>
          <path d="M 160 150 L 160 262 M 160 210 L 190 210 M 160 238 L 182 238"/>
        </g>
      </svg>
      <p class="own__figure num">$500</p>
    </div>
    <div class="own__copy">
      <h2 class="h2" id="own-title" data-split>@include('partials.heading', ['t' => $c['own_title'] ?? '', 'a' => $c['own_accent'] ?? null, 'br' => true])</h2>
      @if (! empty($c['own_lead']))
      <p class="lead">{{ $c['own_lead'] }}</p>
      @endif
      <ul class="ticks ticks--two" data-reveal>
        @foreach ($c['own_items'] ?? [] as $item)
        <li><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg><span>{{ $item }}</span></li>
        @endforeach
      </ul>
      @if (! empty($c['own_note']))
      <p class="own__note">{{ $c['own_note'] }}</p>
      @endif
    </div>
  </div>
</section>
