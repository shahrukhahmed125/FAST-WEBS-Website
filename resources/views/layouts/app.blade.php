@php
    $page = $page ?? \App\Models\Page::forSlug('not-found');
    $faqs = $faqs ?? collect();
    $metaTitle = $page->meta_title ?: $settings->company_name;
    $metaDescription = $page->meta_description ?: $settings->footer_text;
    $ogTitle = $page->og_title ?: $metaTitle;
    $ogDescription = $page->og_description ?: $metaDescription;
    $ogImage = $page->ogImageUrl() ?: $settings->ogImageUrl();
@endphp
<!doctype html>
<html lang="en-US">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>(function(d){d.classList.add('js');try{if(!sessionStorage.getItem('fw-seen')&&!matchMedia('(prefers-reduced-motion: reduce)').matches)d.classList.add('is-first')}catch(e){}setTimeout(function(){if(!window.FWReady)d.classList.remove('js','is-first')},3000);setTimeout(function(){d.classList.remove('is-first');[].forEach.call(document.querySelectorAll('[data-split]'),function(e){e.style.visibility='visible'})},4500)})(document.documentElement);</script>
<title>{{ $metaTitle }}</title>
<meta name="description" content="{{ $metaDescription }}">
@if ($page->meta_keywords)
<meta name="keywords" content="{{ $page->meta_keywords }}">
@endif
@if (in_array($page->slug, ['thank-you', 'not-found'], true))
<meta name="robots" content="noindex">
@endif
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="canonical" href="{{ url()->current() }}">
<meta name="theme-color" content="#f1f3f6">
<meta name="color-scheme" content="light">
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ $settings->company_name }}">
<meta property="og:title" content="{{ $ogTitle }}">
<meta property="og:description" content="{{ $ogDescription }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $ogTitle }}">
<meta name="twitter:description" content="{{ $ogDescription }}">
<meta name="twitter:image" content="{{ $ogImage }}">
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicon-32x32.png') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicon-16x16.png') }}">
<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
<link rel="manifest" href="{{ asset('site.webmanifest') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Geist:wght@300..600&amp;family=Sora:wght@200..700&amp;display=swap">
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v={{ filemtime(public_path('assets/css/style.css')) }}">
@if ($page->slug === 'home')
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'ProfessionalService',
    'name' => $settings->company_name,
    'url' => url('/'),
    'logo' => asset('assets/images/icon-512.png'),
    'image' => $settings->ogImageUrl(),
    'email' => $settings->email,
    'description' => $metaDescription,
    'areaServed' => ['United States', 'United Kingdom', 'Europe'],
    'priceRange' => '$150 to start, then $50 a month',
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endif
@yield('schema')
@if ($faqs->isNotEmpty())
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => $faqs->map(fn ($faq) => [
        '@type' => 'Question',
        'name' => $faq->question,
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => trim(preg_replace('/\s+/', ' ', strip_tags($faq->answer)))],
    ])->values(),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endif
</head>
<body class="@yield('body_class', $page->body_class)">
@include('partials.sprite')
<div class="loader" aria-hidden="true" data-loader><div class="loader__inner"><svg class="loader__mark" viewBox="0 0 500 500"><use href="#fw-mark"/></svg><p class="loader__count"><span data-loader-count>00</span><small>of 48 hours</small></p></div></div>
<div class="cursor" aria-hidden="true" data-cursor><div class="cursor__ring"><span class="cursor__label" data-cursor-label></span></div></div>
@include('partials.header')

@yield('content')

@include('partials.footer')
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="{{ asset('assets/js/vendor/gsap.min.js') }}"></script>
<script src="{{ asset('assets/js/vendor/ScrollTrigger.min.js') }}"></script>
<script src="{{ asset('assets/js/vendor/lenis.min.js') }}"></script>
<script src="{{ asset('assets/js/main.js') }}?v={{ filemtime(public_path('assets/js/main.js')) }}"></script>
<script src="{{ asset('assets/js/fx.js') }}?v={{ file_exists(public_path('assets/js/fx.js')) ? filemtime(public_path('assets/js/fx.js')) : 0 }}"></script>
</body>
</html>
