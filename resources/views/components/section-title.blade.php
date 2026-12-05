@props(['eyebrow' => null, 'title', 'subtitle' => null, 'center' => true])
<div {{ $attributes->merge(['class' => 'section-title mb-5 '.($center ? 'text-center' : '')]) }}>
    @if ($eyebrow) <span class="eyebrow">{{ $eyebrow }}</span> @endif
    <h2>{{ $title }}</h2>
    @if ($subtitle) <p class="text-muted mx-auto">{{ $subtitle }}</p> @endif
</div>
