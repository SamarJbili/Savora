@props(['restaurant', 'filters' => []])
<article class="restaurant-card h-100">
    <a href="{{ route('website.restaurant', $restaurant['id']) }}" class="card-img">
        <img src="{{ $restaurant['image'] }}" alt="{{ $restaurant['name'] }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/placeholder.svg') }}'">
        <span class="badge-cuisine">{{ $restaurant['cuisine'] }}</span>
        <x-rating :value="$restaurant['rating']" class="badge-rating" />
    </a>
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start gap-2">
            <h3 class="h5 mb-1">{{ $restaurant['name'] }}</h3>
            <span class="price-range">{{ $restaurant['price_range'] }}</span>
        </div>
        <p class="location mb-3"><i class="fa-solid fa-location-dot"></i> {{ $restaurant['location'] }}</p>
        <div class="d-flex gap-2">
            <a href="{{ route('website.restaurant', $restaurant['id']) }}" class="btn btn-outline-green flex-fill">View Details</a>
            <a href="{{ route('website.reservation', ['restaurant' => $restaurant['id']] + $filters) }}" class="btn btn-accent flex-fill">Reserve Now</a>
        </div>
    </div>
</article>
