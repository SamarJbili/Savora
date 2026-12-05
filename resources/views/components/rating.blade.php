@props(['value' => 0, 'reviews' => null])
<span {{ $attributes->merge(['class' => 'rating']) }}>
    <i class="fa-solid fa-star"></i> {{ number_format($value, 1) }}
    @if ($reviews) <small>({{ $reviews }})</small> @endif
</span>
