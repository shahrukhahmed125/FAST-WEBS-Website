{{-- Questions for this page, with the heading from faq_title, faq_accent and faq_lead. --}}
@if ($faqs->isNotEmpty())
<section class="section faq" aria-labelledby="faq-title">
  <div class="wrap faq__grid">
    <div class="faq__head" data-reveal>
      <h2 class="h2" id="faq-title">@include('partials.heading', ['t' => $c['faq_title'] ?? 'Questions,', 'a' => $c['faq_accent'] ?? 'answered.', 'br' => true])</h2>
      @if (! empty($c['faq_lead']))
      <p class="lead">{{ $c['faq_lead'] }}</p>
      @endif
    </div>
    <div class="faq__list">
      @foreach ($faqs as $faq)
      <details class="faq__item" id="{{ $faq->anchorId() }}" data-reveal>
        <summary><span class="faq__q">{{ $faq->question }}</span><span class="faq__icon" aria-hidden="true"></span></summary>
        <div class="faq__a">{!! $faq->answer !!}</div>
      </details>
      @endforeach
    </div>
  </div>
</section>
@endif
