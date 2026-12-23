{{-- The closing call to action. Reads cta_title, cta_accent and cta_lead; $golive adds the visitor's own go-live day. --}}
<section class="cta" aria-labelledby="cta-title" data-cta>
  <div class="cta__dial" aria-hidden="true"><svg viewBox="0 0 500 500"><use href="#fw-mark"/></svg></div>
  <div class="wrap cta__inner">
    <h2 class="cta__title" id="cta-title" data-split>{{ $c['cta_title'] ?? '' }}@if (! empty($c['cta_accent']))<br><span class="lux">{{ $c['cta_accent'] }}@if (! empty($golive)) <span class="cta__when" data-golive>this time in two days</span>.@endif</span>@endif</h2>
    @if (! empty($c['cta_lead']))
    <p class="cta__lead" data-reveal>{{ $c['cta_lead'] }}</p>
    @endif
    <div class="cta__actions" data-reveal>@include('partials.contact-buttons')</div>
  </div>
</section>
