{{-- The FAST WEBS chronograph. Drawn on the server, so it shows without JavaScript (hands at 10:10).
     fx.js sets the hands to the visitor's time and drives the 48-hour hand. $mode: 'hero' or 'movement'. --}}
@php $mode = $mode ?? 'hero'; @endphp
<svg class="watch__svg" viewBox="-300 -300 600 600" aria-hidden="true" focusable="false">
  <defs>
    <radialGradient id="dial-{{ $mode }}" cx="0" cy="-60" r="300" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="var(--dial-hi)"/>
      <stop offset="1" stop-color="var(--dial-lo)"/>
    </radialGradient>
  </defs>

  {{-- Case and 48-hour bezel --}}
  <circle class="watch__case" r="296"/>
  <circle class="watch__bezel" r="292"/>
  <g class="watch__bezel-ticks">
    @for ($i = 0; $i < 48; $i++)
      @php $a = deg2rad($i * 7.5 - 90); $major = $i % 6 === 0; $r1 = $major ? 266 : 276; @endphp
      <line class="{{ $major ? 'is-major' : '' }}" x1="{{ round(cos($a) * $r1, 2) }}" y1="{{ round(sin($a) * $r1, 2) }}" x2="{{ round(cos($a) * 288, 2) }}" y2="{{ round(sin($a) * 288, 2) }}"/>
    @endfor
  </g>
  <g class="watch__bezel-nums">
    @for ($i = 0; $i < 48; $i += 6)
      @php $a = deg2rad($i * 7.5 - 90); @endphp
      <text x="{{ round(cos($a) * 247, 2) }}" y="{{ round(sin($a) * 247 + 5, 2) }}">{{ $i === 0 ? '48' : $i }}</text>
    @endfor
  </g>

  {{-- Dial --}}
  <circle class="watch__dial" r="232" fill="url(#dial-{{ $mode }})"/>
  <g class="watch__minute-track">
    @for ($i = 0; $i < 60; $i++)
      @php $a = deg2rad($i * 6 - 90); $five = $i % 5 === 0; @endphp
      @unless ($five)
      <line x1="{{ round(cos($a) * 216, 2) }}" y1="{{ round(sin($a) * 216, 2) }}" x2="{{ round(cos($a) * 226, 2) }}" y2="{{ round(sin($a) * 226, 2) }}"/>
      @endunless
    @endfor
  </g>
  <g class="watch__indices">
    @for ($i = 0; $i < 12; $i++)
      @php $a = deg2rad($i * 30 - 90); @endphp
      @if ($i === 0)
        <line x1="-7" y1="-224" x2="-7" y2="-186"/><line x1="7" y1="-224" x2="7" y2="-186"/>
      @else
        <line x1="{{ round(cos($a) * 224, 2) }}" y1="{{ round(sin($a) * 224, 2) }}" x2="{{ round(cos($a) * 190, 2) }}" y2="{{ round(sin($a) * 190, 2) }}"/>
      @endif
    @endfor
  </g>
  <text class="watch__brand" x="0" y="-116">FAST WEBS</text>
  <text class="watch__sub" x="0" y="-92">MADE IN 48 HOURS</text>

  {{-- Sub-dial: the 48-hour counter --}}
  <g class="watch__subdial" transform="translate(0 104)">
    <circle class="watch__subdial-face" r="52"/>
    @for ($i = 0; $i < 8; $i++)
      @php $a = deg2rad($i * 45 - 90); @endphp
      <line x1="{{ round(cos($a) * 40, 2) }}" y1="{{ round(sin($a) * 40, 2) }}" x2="{{ round(cos($a) * 48, 2) }}" y2="{{ round(sin($a) * 48, 2) }}"/>
    @endfor
    <text class="watch__subdial-label" x="0" y="26">48 H</text>
    <g class="watch__counter" data-watch-counter><line x1="0" y1="8" x2="0" y2="-42"/><circle r="4"/></g>
  </g>

  {{-- The 48-hour marker on the bezel --}}
  <g class="watch__marker" data-watch-marker><path d="M 0 -299 L 9 -284 L -9 -284 Z"/></g>

  {{-- Hands (10:10 until fx.js sets the real time) --}}
  <g class="watch__hand watch__hand--hour" data-watch-hour transform="rotate(305)">
    <path d="M -6 24 L -5 -128 L 0 -140 L 5 -128 L 6 24 Z"/><line class="watch__lume" x1="0" y1="-30" x2="0" y2="-122"/>
  </g>
  <g class="watch__hand watch__hand--minute" data-watch-minute transform="rotate(60)">
    <path d="M -4.5 28 L -3.5 -196 L 0 -210 L 3.5 -196 L 4.5 28 Z"/><line class="watch__lume" x1="0" y1="-40" x2="0" y2="-190"/>
  </g>
  <g class="watch__hand watch__hand--second" data-watch-second transform="rotate(0)">
    <line x1="0" y1="48" x2="0" y2="-226"/><circle cx="0" cy="34" r="7"/>
  </g>
  <circle class="watch__cap" r="9"/>
  <circle class="watch__cap-dot" r="3"/>
</svg>
<span class="watch__glare" aria-hidden="true"></span>
