{{-- One website in the portfolio row. Needs $project. --}}
<article class="pcard">
  <div class="pcard__media">
    <img src="{{ $project->imageUrl() }}"@if ($project->imageSrcset()) srcset="{{ $project->imageSrcset() }}" sizes="(min-width: 1024px) 560px, 84vw"@endif width="1600" height="1000" alt="Home page of the {{ $project->name }} website" loading="lazy" decoding="async">
  </div>
  <h3 class="pcard__name">{{ $project->name }}</h3>
  <p class="pcard__meta">{{ $project->industry }}@if ($project->location) &middot; {{ $project->location }}@endif</p>
  @if ($project->url)
  <a class="textlink pcard__link" href="{{ $project->url }}" target="_blank" rel="noopener">Visit {{ $project->displayUrl() }}<span class="sr-only"> (opens in a new tab)</span></a>
  @endif
</article>
