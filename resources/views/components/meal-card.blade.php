@props(['meal', 'showRestaurant' => false])
<article class="meal-card h-100">
    <div class="meal-img">
        <img src="{{ $meal['image'] }}" alt="{{ $meal['name'] }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/placeholder.svg') }}'">
        @if ($meal['popular'] ?? false) <span class="badge-popular"><i class="fa-solid fa-fire"></i> Popular</span> @endif
    </div>
    <div class="meal-body">
        <div class="d-flex justify-content-between gap-2">
            <h3 class="h6 mb-1">{{ $meal['name'] }}</h3>
            <strong class="meal-price">{{ number_format($meal['price'], 2) }}&nbsp;TND</strong>
        </div>
        @if ($showRestaurant && isset($meal['restaurant'])) <div class="small text-accent mb-1"><i class="fa-solid fa-utensils"></i> {{ $meal['restaurant'] }}</div> @endif
        <p class="small text-muted mb-0">{{ $meal['description'] }}</p>
    </div>
</article>
