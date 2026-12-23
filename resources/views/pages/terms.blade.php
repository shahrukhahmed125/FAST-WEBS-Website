@extends('layouts.app')

@section('body_class', 'page-legal')

@section('content')
<main id="main">

  @include('partials.page-hero', ['crumb' => 'Terms of Service'])

  <section class="section legal">
    <div class="wrap legal__layout">
      <div class="legal__aside">
        <nav class="legal__toc" aria-label="On this page">
          <p class="legal__toc-title">On this page</p>
          <ol>
            @foreach ($page->tableOfContents() as $item)
            <li><a href="#{{ $item['id'] }}">{{ $item['title'] }}</a></li>
            @endforeach
          </ol>
        </nav>
      </div>
      <article class="prose">
        {!! $page->bodyWithAnchors() !!}
      </article>
    </div>
  </section>

</main>
@endsection
