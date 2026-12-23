{{-- A heading with optional accent words: t = title, a = accent, br = accent on its own line. --}}
{{ $t ?? '' }}@if (! empty($a))@if (! empty($br))<br>@else{{ ' ' }}@endif<span class="lux">{{ $a }}</span>@endif
