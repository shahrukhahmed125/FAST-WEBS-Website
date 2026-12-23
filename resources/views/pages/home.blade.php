@extends('layouts.app')

@section('content')
@php
    $c = $page->content ?? [];
    $feature = $projects->first(fn ($p) => str_contains(strtolower($p->name), 'moveassist')) ?? $projects->first();
    $second = $projects->first(fn ($p) => str_contains(strtolower($p->name), 'dorset')) ?? $feature;
    $gallery = $feature ? collect([$feature])->merge($projects->reject(fn ($p) => $p->id === $feature->id)) : $projects;
    $thumb = fn ($p) => \App\Models\Project::fileUrl(str_replace('-1600.webp', '-960.webp', (string) $p->image));
    $slug = fn ($v) => \Illuminate\Support\Str::slug($v ?: 'free');
    $inds = $c['ind_items'] ?? [];
    $ind0 = $inds[0] ?? null;
    $chats = $c['changes_items'] ?? [];
    $chat0 = $chats[0] ?? null;
@endphp
<main id="main">

  {{-- 1. Hero: the promise, and a watch that tells the visitor's own time --}}
  <section class="hero" aria-labelledby="hero-title" data-hero>
    <div class="wrap hero__grid">
      <div class="hero__copy">
        @if (! empty($c['status_text']))
        <p class="hero__status" data-intro><span class="hero__led" aria-hidden="true"></span>{{ $c['status_text'] }}</p>
        @endif
        <h1 class="h1 hero__title" id="hero-title" data-split>@include('partials.heading', ['t' => $page->hero_title, 'a' => $page->hero_accent, 'br' => $page->hero_accent_break])</h1>
        @if ($page->hero_lead)
        <p class="hero__lead" data-intro>{{ $page->hero_lead }}</p>
        @endif
        <div class="hero__actions" data-intro>
          <a class="btn btn--primary btn--lg" href="{{ route('contact') }}#contact-form" data-inquiry="consult" data-magnetic><span class="btn__label">Book a call</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow-r"/></svg></span></a>
          <a class="textlink" href="#movement">See how 48 hours works <svg class="ic" aria-hidden="true"><use href="#i-arrow"/></svg></a>
        </div>
      </div>
      <figure class="hero__watch watch" data-watch="hero" data-intro>
        <div class="watch__body" data-tilt>@include('partials.watch', ['mode' => 'hero'])</div>
        <figcaption class="watch__caption">{{ $c['watch_caption'] ?? '' }} <strong data-golive>this time in two days</strong>.</figcaption>
      </figure>
    </div>
  </section>

  {{-- 2. Proof first: websites we've launched, with previews that follow the cursor --}}
  @if ($projects->isNotEmpty())
  <section class="section section--tight launched" aria-labelledby="launched-title" data-launched>
    <div class="wrap">
      <div class="launched__head" data-reveal>
        <h2 class="label" id="launched-title">{{ $c['launched_title'] ?? 'Recently launched' }}</h2>
        @if (! empty($c['launched_lead']))<p>{{ $c['launched_lead'] }}</p>@endif
      </div>
      <ol class="launched__list">
        @foreach ($projects as $project)
        <li class="launched__row" data-reveal>
          <a href="{{ route('work') }}#{{ \Illuminate\Support\Str::slug($project->name) }}" data-preview="{{ $thumb($project) }}">
            <span class="launched__name">{{ $project->name }}</span>
            <span class="launched__meta">{{ $project->industry }}</span>
            <span class="launched__place">{{ $project->location }}</span>
            <svg class="ic launched__go" aria-hidden="true"><use href="#i-arrow-r"/></svg>
          </a>
        </li>
        @endforeach
      </ol>
    </div>
    <div class="launched__float" aria-hidden="true" data-preview-float><img src="{{ $feature ? $thumb($feature) : '' }}" alt="" width="960" height="600" decoding="async"></div>
  </section>
  @endif

  {{-- 3. The problem: why a website matters, lit word by word --}}
  @if (! empty($c['problem_lines']))
  <section class="section problem" aria-label="Why your website matters">
    <div class="wrap">
      <p class="problem__text" data-words>@foreach ($c['problem_lines'] as $line)<span class="problem__line">{{ $line }}</span> @endforeach</p>
    </div>
  </section>
  @endif

  {{-- 4. Three ways to get a website, told plainly --}}
  <section class="section ways" aria-labelledby="ways-title">
    <div class="wrap">
      <header class="head" data-reveal>
        <h2 class="h2" id="ways-title" data-split>@include('partials.heading', ['t' => $c['ways_title'] ?? '', 'a' => $c['ways_accent'] ?? null, 'br' => true])</h2>
      </header>
      <div class="ways__table" role="table" aria-label="Three ways to get a business website">
        <div class="ways__row ways__row--head" role="row">
          <span role="columnheader"><span class="sr-only">Option</span></span>
          <span role="columnheader">Time</span>
          <span role="columnheader">Cost</span>
          <span role="columnheader">After launch</span>
        </div>
        @foreach ($c['ways_rows'] ?? [] as $row)
        <div class="ways__row{{ $loop->last ? ' ways__row--us' : '' }}" role="row" data-reveal>
          <span class="ways__name" role="rowheader">@if ($loop->last)<svg class="ways__mark" viewBox="0 0 500 500" aria-hidden="true"><use href="#fw-mark"/></svg>@endif{{ $row['name'] ?? '' }}</span>
          <span class="ways__cell" role="cell"><span class="ways__k" aria-hidden="true">Time</span>{{ $row['time'] ?? '' }}</span>
          <span class="ways__cell" role="cell"><span class="ways__k" aria-hidden="true">Cost</span>{{ $row['cost'] ?? '' }}</span>
          <span class="ways__cell" role="cell"><span class="ways__k" aria-hidden="true">After launch</span>{{ $row['after'] ?? '' }}</span>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- 5. What you're buying: three panels that stack as you scroll --}}
  @php $gi = $c['get_items'] ?? []; @endphp
  <section class="section get" aria-labelledby="get-title">
    <div class="wrap">
      <header class="head" data-reveal>
        <h2 class="h2" id="get-title" data-split>@include('partials.heading', ['t' => $c['get_title'] ?? '', 'a' => $c['get_accent'] ?? null, 'br' => true])</h2>
      </header>
      <div class="get__stack">
        <article class="get__panel" data-stack-panel>
          <div class="get__copy">
            <p class="get__index" aria-hidden="true">1 of 3</p>
            <h3 class="get__title">{{ $gi[0]['title'] ?? '' }}</h3>
            <p>{{ $gi[0]['text'] ?? '' }}</p>
          </div>
          @if ($second)
          <div class="get__visual get__visual--site">
            <div class="get__browser">
              <span class="dots" aria-hidden="true"><i></i><i></i><i></i></span>
              <img src="{{ $second->imageUrl() }}"@if ($second->imageSrcset()) srcset="{{ $second->imageSrcset() }}" sizes="(min-width: 1024px) 640px, 90vw"@endif width="1600" height="1000" alt="The {{ $second->name }} website we designed and built" loading="lazy" decoding="async">
            </div>
          </div>
          @endif
        </article>
        <article class="get__panel get__panel--team" data-stack-panel>
          <div class="get__copy">
            <p class="get__index" aria-hidden="true">2 of 3</p>
            <h3 class="get__title">{{ $gi[1]['title'] ?? '' }}</h3>
            <p>{{ $gi[1]['text'] ?? '' }}</p>
          </div>
          <div class="get__visual get__team">
            <div class="get__role">
              <span class="get__medal" aria-hidden="true"><svg class="ic"><use href="#i-user"/></svg></span>
              <h4>{{ $c['pm_title'] ?? '' }}</h4>
              <p>{{ $c['pm_text'] ?? '' }}</p>
            </div>
            <div class="get__role">
              <span class="get__medal" aria-hidden="true"><svg class="ic"><use href="#i-code"/></svg></span>
              <h4>{{ $c['dev_title'] ?? '' }}</h4>
              <p>{{ $c['dev_text'] ?? '' }}</p>
            </div>
            @if (! empty($c['ratio_number']))
            <p class="get__ratio"><span class="num">{{ $c['ratio_number'] }}</span><span>{{ $c['ratio_text'] ?? '' }}</span></p>
            @endif
          </div>
        </article>
        <article class="get__panel get__panel--changes" data-stack-panel>
          <div class="get__copy">
            <p class="get__index" aria-hidden="true">3 of 3</p>
            <h3 class="get__title">{{ $gi[2]['title'] ?? '' }}</h3>
            <p>{{ $gi[2]['text'] ?? '' }}</p>
          </div>
          <div class="get__visual">
            <ul class="get__changes">
              @foreach ($c['get_changes'] ?? [] as $item)
              <li><span>{{ $item }}</span><span class="get__free"><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg>Included</span></li>
              @endforeach
            </ul>
          </div>
        </article>
      </div>
    </div>
  </section>

  {{-- 6. Signature: the 48-hour movement. Pinned: the watch winds while a website assembles --}}
  <section class="movement is-dark" id="movement" aria-labelledby="movement-title" data-movement>
    <div class="movement__pin">
      <div class="wrap movement__grid">
        <div class="movement__copy">
          <h2 class="h2" id="movement-title">@include('partials.heading', ['t' => $c['clock_title'] ?? '', 'a' => $c['clock_accent'] ?? null, 'br' => true])</h2>
          @if (! empty($c['clock_lead']))<p class="lead">{{ $c['clock_lead'] }}</p>@endif
          <ol class="movement__steps">
            @foreach ($c['clock_steps'] ?? [] as $i => $step)
            <li class="movement__step{{ $i === 0 ? ' is-active' : '' }}" data-step="{{ (int) ($step['hour'] ?? 0) }}">
              <p class="movement__hour"><span class="num">{{ str_pad((string) ($step['hour'] ?? '0'), 2, '0', STR_PAD_LEFT) }}</span> h</p>
              <div>
                <h3 class="movement__title">{{ $step['title'] ?? '' }}</h3>
                <p>{{ $step['text'] ?? '' }}</p>
              </div>
            </li>
            @endforeach
          </ol>
        </div>
        <div class="movement__stage" aria-hidden="true">
          <div class="movement__frame">
            <div class="movement__bar"><span class="dots"><i></i><i></i><i></i></span><span class="movement__url">your-business.com</span><span class="movement__state" data-frame-state>Brief received</span></div>
            <div class="movement__screen">
              <svg class="movement__wire" viewBox="0 0 800 500" preserveAspectRatio="none">
                <rect x="40" y="30" width="120" height="18" rx="4"/><rect x="520" y="30" width="240" height="18" rx="4"/>
                <rect x="40" y="110" width="360" height="36" rx="6"/><rect x="40" y="160" width="300" height="36" rx="6"/>
                <rect x="40" y="226" width="320" height="12" rx="4"/><rect x="40" y="248" width="260" height="12" rx="4"/>
                <rect x="40" y="296" width="150" height="44" rx="22"/><rect x="450" y="100" width="310" height="260" rx="16"/>
                <rect x="40" y="400" width="220" height="70" rx="10"/><rect x="290" y="400" width="220" height="70" rx="10"/><rect x="540" y="400" width="220" height="70" rx="10"/>
              </svg>
              @if ($feature)
              <img class="movement__site" src="{{ $thumb($feature) }}" width="960" height="600" alt="" loading="lazy" decoding="async">
              @endif
              <span class="movement__scan"></span>
            </div>
          </div>
          <div class="movement__watch watch" data-watch="movement">@include('partials.watch', ['mode' => 'movement'])</div>
          <p class="movement__count"><span class="num" data-movement-hours>00</span><small>of 48 hours</small></p>
        </div>
      </div>
    </div>
  </section>

  {{-- 7. After launch: a conversation with your project manager --}}
  <section class="section chat" aria-labelledby="chat-title" data-chat>
    <div class="wrap chat__grid">
      <div class="chat__copy">
        <h2 class="h2" id="chat-title" data-split>@include('partials.heading', ['t' => $c['chat_title'] ?? '', 'a' => $c['chat_accent'] ?? null, 'br' => true])</h2>
        @if (! empty($c['chat_lead']))<p class="lead">{{ $c['chat_lead'] }}</p>@endif
        <div class="chat__chips" role="group" aria-label="Pick a request">
          @foreach ($chats as $i => $item)
          <button type="button" class="chip" aria-pressed="{{ $i === 0 ? 'true' : 'false' }}" data-ask="{{ $item['ask'] ?? $item['label'] ?? '' }}" data-reply="{{ $item['text'] ?? '' }}" data-verdict="{{ $item['verdict'] ?? '' }}">{{ $item['label'] ?? '' }}</button>
          @endforeach
        </div>
      </div>
      <div class="chat__device" data-reveal>
        <div class="chat__top">
          <span class="chat__avatar" aria-hidden="true"><svg viewBox="0 0 500 500"><use href="#fw-mark"/></svg></span>
          <span class="chat__who"><strong>Your project manager</strong><small><i aria-hidden="true"></i>FAST WEBS</small></span>
        </div>
        <div class="chat__thread" aria-live="polite" data-chat-thread>
          @if ($chat0)
          <p class="chat__msg chat__msg--you"><span class="sr-only">You: </span>{{ $chat0['ask'] ?? '' }}</p>
          <p class="chat__msg chat__msg--pm"><span class="sr-only">Your project manager: </span>{{ $chat0['text'] ?? '' }}</p>
          <p class="chat__verdict" data-state="{{ $slug($chat0['verdict'] ?? '') }}">{{ $chat0['verdict'] ?? '' }}</p>
          @endif
        </div>
        @if (! empty($c['chat_note']))<p class="chat__note">{{ $c['chat_note'] }}</p>@endif
      </div>
    </div>
  </section>

  {{-- 8. Why we're good at it: a bezel turns to each reason --}}
  <section class="section why" aria-labelledby="why-title" data-why>
    <div class="wrap why__grid">
      <div class="why__aside">
        <div class="why__sticky">
          <h2 class="h2" id="why-title" data-split>@include('partials.heading', ['t' => $c['why_title'] ?? '', 'a' => $c['why_accent'] ?? null, 'br' => true])</h2>
          <div class="why__bezel" aria-hidden="true">
            <svg viewBox="-160 -160 320 320">
              <circle class="why__ring" r="152"/>
              <g data-why-ring>
                @for ($i = 0; $i < 60; $i++)
                  @php $a = deg2rad($i * 6 - 90); $q = $i % 15 === 0; @endphp
                  <line class="{{ $q ? 'is-major' : '' }}" x1="{{ round(cos($a) * ($q ? 116 : 128), 2) }}" y1="{{ round(sin($a) * ($q ? 116 : 128), 2) }}" x2="{{ round(cos($a) * 140, 2) }}" y2="{{ round(sin($a) * 140, 2) }}"/>
                @endfor
                @foreach ([0, 90, 180, 270] as $n => $deg)
                  @php $a = deg2rad($deg - 90); $x = round(cos($a) * 94, 2); $y = round(sin($a) * 94, 2); @endphp
                  <text x="{{ $x }}" y="{{ $y + 7 }}" data-why-label>{{ $n + 1 }}</text>
                @endforeach
              </g>
              <path class="why__pointer" d="M 0 -150 L 9 -164 L -9 -164 Z"/>
              <circle class="why__hub" r="44"/>
              <text class="why__hub-num" x="0" y="12" data-why-num>1</text>
            </svg>
          </div>
        </div>
      </div>
      <ol class="why__list">
        @foreach ($c['why_items'] ?? [] as $i => $item)
        <li class="why__item{{ $i === 0 ? ' is-active' : '' }}" data-why-item="{{ $i }}">
          <h3 class="why__title">{{ $item['title'] ?? '' }}</h3>
          <p>{{ $item['text'] ?? '' }}</p>
        </li>
        @endforeach
      </ol>
    </div>
  </section>

  {{-- 9. Our work: a horizontal gallery inside the vertical scroll --}}
  @if ($gallery->isNotEmpty())
  <section class="gallery" aria-labelledby="gallery-title" data-gallery>
    <div class="gallery__pin">
      <div class="wrap gallery__head">
        <h2 class="h2" id="gallery-title">@include('partials.heading', ['t' => $c['work_title'] ?? '', 'a' => $c['work_accent'] ?? null])</h2>
        <a class="textlink" href="{{ route('work') }}">See all our work <svg class="ic" aria-hidden="true"><use href="#i-arrow-r"/></svg></a>
      </div>
      <div class="gallery__viewport">
        <ul class="gallery__track" data-gallery-track>
          @foreach ($gallery as $i => $project)
          <li class="gallery__slide{{ $i === 0 ? ' gallery__slide--lead' : '' }}">
            <a class="gallery__media" href="{{ route('work') }}#{{ \Illuminate\Support\Str::slug($project->name) }}" data-cursor="View">
              <img src="{{ $project->imageUrl() }}"@if ($project->imageSrcset()) srcset="{{ $project->imageSrcset() }}" sizes="(min-width: 1024px) 56vw, 84vw"@endif width="1600" height="1000" alt="Home page of the {{ $project->name }} website" loading="lazy" decoding="async">
              @if ($i === 0 && $project->phoneImageUrl())
              <img class="gallery__phone" src="{{ $project->phoneImageUrl() }}" width="480" height="1039" alt="" loading="lazy" decoding="async">
              @endif
            </a>
            <div class="gallery__caption">
              <h3 class="gallery__name">{{ $project->name }}</h3>
              <p>{{ $project->industry }}@if ($project->location), {{ $project->location }}@endif</p>
              @if ($i === 0 && ! empty($c['case_points']))
              <ul class="gallery__points">
                @foreach ($c['case_points'] as $point)
                <li>{{ $point }}</li>
                @endforeach
              </ul>
              @endif
            </div>
          </li>
          @endforeach
        </ul>
      </div>
    </div>
  </section>
  @endif

  {{-- 10. Price: the path, and a dial that adds up what you'd pay --}}
  <section class="section price" aria-labelledby="price-title" data-price>
    <div class="wrap">
      <header class="head" data-reveal>
        <h2 class="h2" id="price-title" data-split>@include('partials.heading', ['t' => $c['price_title'] ?? '', 'a' => $c['price_accent'] ?? null, 'br' => true])</h2>
        @if (! empty($c['price_lead']))<p class="lead">{{ $c['price_lead'] }}</p>@endif
      </header>
      <div class="price__grid">
        <div class="price__calc bezel" data-reveal>
          <div class="price__core bezel__core">
            <div class="price__dial" aria-hidden="true">
              <svg viewBox="-120 -120 240 240">
                @for ($m = 0; $m < 24; $m++)
                  @php $a0 = deg2rad($m * 15 - 90 + 1.8); $a1 = deg2rad(($m + 1) * 15 - 90 - 1.8); @endphp
                  <path class="price__seg{{ $m < 12 ? ' is-on' : '' }}" data-seg="{{ $m + 1 }}" d="M {{ round(cos($a0) * 108, 2) }} {{ round(sin($a0) * 108, 2) }} A 108 108 0 0 1 {{ round(cos($a1) * 108, 2) }} {{ round(sin($a1) * 108, 2) }}"/>
                @endfor
              </svg>
              <p class="price__total"><span class="num" data-price-total>$700</span><small data-price-note>over 12 months</small></p>
            </div>
            <label class="price__label" for="price-months">Months with us <strong data-price-months>12</strong></label>
            <input class="price__range" id="price-months" type="range" min="1" max="24" step="1" value="12" data-price-range>
            <p class="price__fine">Month one is part of your $150. {{ $c['guarantee_pay'] ?? '' }}</p>
          </div>
        </div>
        <div class="price__path" data-reveal>
          <ol class="price__stops">
            <li><p class="price__amt num">$150</p><p>Design, build and your first month</p></li>
            <li><p class="price__amt num">$50<small>/month</small></p><p>From month two. Cancel any time.</p></li>
            <li class="price__stop--opt"><p class="price__amt num">$500</p><p>Optional. Buy your website outright.</p></li>
          </ol>
          <h3 class="price__inc">Every month includes</h3>
          <ul class="ticks">
            @foreach ($c['price_items'] ?? [] as $item)
            <li><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg><span>{{ $item }}</span></li>
            @endforeach
          </ul>
          <a class="btn btn--primary" href="{{ route('contact') }}#contact-form" data-inquiry="pricing" data-magnetic><span class="btn__label">Start my website</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow-r"/></svg></span></a>
        </div>
      </div>
    </div>
  </section>

  {{-- 11. Own it: the key turns as you arrive --}}
  @include('partials.own')

  {{-- 12. Your business: pick a trade and see the pages we'd usually build --}}
  <section class="section trade is-dark" aria-labelledby="trade-title" data-trade>
    <div class="wrap trade__grid">
      <div class="trade__copy">
        <h2 class="h2" id="trade-title" data-split>@include('partials.heading', ['t' => $c['ind_title'] ?? '', 'a' => $c['ind_accent'] ?? null, 'br' => true])</h2>
        @if (! empty($c['ind_lead']))<p class="lead">{{ $c['ind_lead'] }}</p>@endif
        <div class="trade__chips" role="group" aria-label="Pick your business">
          @foreach ($inds as $i => $item)
          <button type="button" class="chip" aria-pressed="{{ $i === 0 ? 'true' : 'false' }}" data-name="{{ $item['name'] ?? '' }}" data-pages="{{ $item['pages'] ?? '' }}">{{ $item['name'] ?? '' }}</button>
          @endforeach
        </div>
        @if (! empty($c['ind_note']))<p class="trade__note">{{ $c['ind_note'] }}</p>@endif
      </div>
      <div class="trade__map" data-reveal>
        <p class="trade__for">Pages we’d usually build for a <strong data-trade-name>{{ \Illuminate\Support\Str::lower($ind0['name'] ?? 'business') }}</strong></p>
        <div class="trade__tree" aria-live="polite">
          <p class="trade__root"><svg viewBox="0 0 500 500" aria-hidden="true"><use href="#fw-mark"/></svg>Home</p>
          <ul class="trade__pages" data-trade-pages>
            @foreach (array_filter(array_map('trim', explode(',', $ind0['pages'] ?? ''))) as $p)
            <li>{{ $p }}</li>
            @endforeach
            <li class="trade__fixed">About</li>
            <li class="trade__fixed">Contact</li>
          </ul>
        </div>
        <a class="btn btn--primary" href="{{ route('contact') }}#contact-form" data-inquiry="consult" data-trade-cta data-magnetic><span class="btn__label">Plan mine on a call</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow-r"/></svg></span></a>
      </div>
    </div>
  </section>

  {{-- 13. Other services --}}
  <section class="section services" aria-labelledby="services-title">
    <div class="wrap">
      <header class="head" data-reveal>
        <h2 class="h2" id="services-title" data-split>@include('partials.heading', ['t' => $c['services_title'] ?? '', 'a' => $c['services_accent'] ?? null, 'br' => true])</h2>
        @if (! empty($c['services_lead']))<p class="lead">{{ $c['services_lead'] }}</p>@endif
      </header>
      @include('partials.quoted-services')
    </div>
  </section>

  {{-- 14. The refund promise --}}
  <section class="section section--tight refund" aria-labelledby="refund-title">
    <div class="wrap refund__grid">
      <div class="refund__seal" aria-hidden="true">
        <svg viewBox="-150 -150 300 300">
          <defs><path id="seal-path" d="M -114 0 A 114 114 0 1 1 114 0 A 114 114 0 1 1 -114 0"/></defs>
          <circle class="refund__ring" r="142"/>
          <circle class="refund__ring refund__ring--in" r="90"/>
          <g class="refund__spin"><text><textPath href="#seal-path">FULL REFUND BEFORE LAUNCH • FULL REFUND BEFORE LAUNCH •</textPath></text></g>
          <text class="refund__amt" x="0" y="14">$150</text>
        </svg>
      </div>
      <div class="refund__copy" data-reveal>
        <h2 class="h2" id="refund-title">@include('partials.heading', ['t' => $c['guarantee_title'] ?? '', 'a' => $c['guarantee_accent'] ?? null, 'br' => true])</h2>
        @if (! empty($c['guarantee_text']))<p class="lead">{{ $c['guarantee_text'] }}</p>@endif
      </div>
    </div>
  </section>

  {{-- 15. Questions, then the closing call --}}
  @include('partials.faq')
  @include('partials.cta', ['golive' => true])

</main>
@endsection
