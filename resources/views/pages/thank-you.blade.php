@extends('layouts.app')

@section('content')
<main id="main">

  @include('partials.page-hero', ['crumb' => 'Thank you'])

  <section class="section section--tight" aria-label="Where to next">
    <div class="wrap">
      <ul class="next-links">
        <li><a class="btn btn--primary" href="{{ route('work') }}"><span class="btn__label">See our work</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow-r"/></svg></span></a></li>
        <li><a class="btn btn--ghost" href="{{ route('start') }}"><span class="btn__label">Start your brief</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow-r"/></svg></span></a></li>
        <li><a class="btn btn--ghost" href="{{ route('home') }}"><span class="btn__label">Back to the home page</span><span class="btn__icon"><svg class="ic" aria-hidden="true"><use href="#i-arrow-r"/></svg></span></a></li>
      </ul>
    </div>
  </section>

</main>
@endsection
