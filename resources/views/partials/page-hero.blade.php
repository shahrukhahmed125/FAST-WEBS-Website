{{-- Top of an inner page: breadcrumb, title and lead. Needs $page and $crumb. --}}
<section class="phero" aria-labelledby="page-title">
  <div class="phero__art watch" aria-hidden="true" data-phero-art>@include('partials.watch', ['mode' => 'page'])</div>
  <div class="wrap phero__inner">
    <nav class="crumbs" aria-label="Breadcrumb" data-intro><ol><li><a href="{{ route('home') }}">Home</a></li><li aria-current="page">{{ $crumb }}</li></ol></nav>
    <h1 class="phero__title" id="page-title" data-intro>@include('partials.heading', ['t' => $page->hero_title, 'a' => $page->hero_accent, 'br' => $page->hero_accent_break])</h1>
    @if ($page->hero_lead)
    <p class="phero__lead" data-intro>{{ $page->hero_lead }}</p>
    @endif
  </div>
</section>
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => $crumb, 'item' => url()->current()],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
