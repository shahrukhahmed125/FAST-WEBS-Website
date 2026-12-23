{{-- The main call to action, plus WhatsApp and phone once their numbers are saved in Site settings. --}}
<a class="btn btn--primary btn--lg" href="{{ route('contact') }}#contact-form" data-inquiry="{{ $inquiry ?? 'consult' }}"><span class="btn__label">{{ $label ?? 'Book a call' }}</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow-r"/></svg></span></a>
@if ($settings->whatsappUrl())
<a class="btn btn--ghost btn--lg" href="{{ $settings->whatsappUrl() }}" target="_blank" rel="noopener"><span class="btn__label">WhatsApp us</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-wa"/></svg></span></a>
@endif
@if ($settings->telUrl())
<a class="textlink" href="{{ $settings->telUrl() }}">Or call {{ $settings->phone }}</a>
@endif
