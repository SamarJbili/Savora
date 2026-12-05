@extends('layouts.app')

@section('title', 'Restaurants')

@section('content')
<section class="page-hero">
    <div class="container">
        <h1>Our Restaurants</h1>
        <p>Find the perfect place for every occasion.</p>
    </div>
</section>

<section class="section pt-0">
    <div class="container">
        <div class="filter-bar" id="restaurantFilters">
            <div class="row g-3 align-items-end">
                <div class="col-lg-4">
                    <label class="form-label" for="f-search">Search</label>
                    <div class="input-icon"><i class="fa-solid fa-magnifying-glass"></i><input type="search" id="f-search" class="form-control" placeholder="Restaurant name or cuisine…"></div>
                </div>
                <div class="col-6 col-lg-2">
                    <label class="form-label" for="f-city">Location</label>
                    <select id="f-city" class="form-select">
                        <option value="">All</option>
                        @foreach ($cities as $c) <option value="{{ $c }}" @selected(($filters['location'] ?? '') === $c)>{{ $c }}</option> @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label class="form-label" for="f-cuisine">Cuisine</label>
                    <select id="f-cuisine" class="form-select">
                        <option value="">All</option>
                        @foreach ($cuisines as $c) <option value="{{ $c }}">{{ $c }}</option> @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label class="form-label" for="f-rating">Min. rating</label>
                    <select id="f-rating" class="form-select">
                        <option value="0">Any</option><option value="4.5">4.5+</option><option value="4.0">4.0+</option>
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label class="form-label" for="f-sort">Sort by</label>
                    <select id="f-sort" class="form-select">
                        <option value="rating">Top rated</option><option value="name">Name A–Z</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center my-4">
            <p class="mb-0 text-muted"><strong id="resultCount">{{ count($restaurants) }}</strong> restaurants found
                @if (!empty($filters['date'])) · <span class="text-accent">{{ $filters['date'] }} at {{ $filters['time'] ?? '' }} for {{ $filters['guests'] ?? 2 }} guests</span> @endif
            </p>
        </div>

        <div class="row g-4" id="restaurantGrid">
            @foreach ($restaurants as $restaurant)
                <div class="col-md-6 col-lg-4 restaurant-item"
                     data-name="{{ strtolower($restaurant['name'].' '.$restaurant['cuisine']) }}" data-city="{{ $restaurant['city'] }}"
                     data-cuisine="{{ $restaurant['cuisine'] }}" data-rating="{{ $restaurant['rating'] }}" data-title="{{ $restaurant['name'] }}">
                    <x-restaurant-card :restaurant="$restaurant" :filters="$filters" />
                </div>
            @endforeach
        </div>
        <div class="empty-state d-none" id="noResults"><i class="fa-regular fa-face-frown"></i><h3 class="h5">No restaurants match your search</h3><p>Try changing or clearing your filters.</p></div>
    </div>
</section>
@endsection
