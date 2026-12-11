@foreach ($faqs as $faq)
        <details class="faq__item" id="{{ $faq->anchorId() }}">
          <summary><h3>{{ $faq->question }}</h3><span class="faq__icon" aria-hidden="true"></span></summary>
          <div class="faq__a">{!! $faq->answer !!}</div>
        </details>
@endforeach
