{{-- The quoted services as an index list. Needs $services; $full adds each service's highlights. --}}
<ul class="svc">
  @foreach ($services->where('slug', '!=', 'website') as $service)
  <li class="svc__row{{ ! empty($full) ? ' svc__row--full' : '' }}" data-reveal>
    <span class="svc__icon" aria-hidden="true"><svg class="ic"><use href="#{{ $service->icon }}"/></svg></span>
    <div class="svc__text">
      <h3 class="svc__name">{{ $service->name }}</h3>
      <p>{{ ! empty($full) ? $service->summary : ($service->tagline ?: $service->summary) }}</p>
      @if (! empty($full) && ! empty($service->highlights))
      <ul class="svc__tags">
        @foreach ($service->highlights as $highlight)
        <li>{{ $highlight }}</li>
        @endforeach
      </ul>
      @endif
    </div>
    <a class="svc__cta" href="{{ route('contact') }}#contact-form" data-inquiry="{{ $service->inquiry_key }}"><span>{{ $service->button_label ?: 'Get a quote' }}</span><span class="sr-only"> for {{ $service->name }}</span><svg class="ic" aria-hidden="true"><use href="#i-arrow-r"/></svg></a>
  </li>
  @endforeach
</ul>
