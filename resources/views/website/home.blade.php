@extends('layouts.app')

@section('title', 'Discover & Reserve Your Perfect Dining Experience')

@section('content')
{{-- HERO --}}
<section class="hero">
    <div class="container">
        <span class="hero-badge"><i class="fa-solid fa-star text-warning"></i> Rated 4.8 by 10,000+ happy diners</span>
        <h1>Discover &amp; Reserve Your <em>Perfect</em> Dining Experience</h1>
        <p class="lead mt-3">Find the best restaurants around you, pick your table and pre-order your favourite meals — in less than a minute.</p>

        <form class="search-card" action="{{ route('website.restaurants') }}" method="GET">
            <div class="row g-3 align-items-end">
                <div class="col-md-6 col-lg-3">
                    <label class="form-label" for="s-location"><i class="fa-solid fa-location-dot text-accent"></i> Location</label>
                    <select class="form-select" id="s-location" name="location">
                        <option value="">All cities</option>
                        @foreach ($cities as $city) <option value="{{ $city }}">{{ $city }}</option> @endforeach
                    </select>
                </div>
                <div class="col-md-6 col-lg-3">
                    <label class="form-label" for="s-date"><i class="fa-regular fa-calendar text-accent"></i> Date</label>
                    <input type="date" class="form-control" id="s-date" name="date" data-min-today required>
                </div>
                <div class="col-6 col-lg-2">
                    <label class="form-label" for="s-time"><i class="fa-regular fa-clock text-accent"></i> Time</label>
                    <select class="form-select" id="s-time" name="time">
                        @foreach ($slots as $slot) <option value="{{ $slot }}" @selected($slot === '20:00')>{{ $slot }}</option> @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label class="form-label" for="s-guests"><i class="fa-solid fa-user-group text-accent"></i> Guests</label>
                    <select class="form-select" id="s-guests" name="guests">
                        @for ($g = 1; $g <= 10; $g++) <option value="{{ $g }}" @selected($g === 2)>{{ $g }} {{ $g === 1 ? 'guest' : 'guests' }}</option> @endfor
                    </select>
                </div>
                <div class="col-lg-2 d-grid">
                    <button type="submit" class="btn btn-accent py-3"><i class="fa-solid fa-magnifying-glass me-1"></i> Search</button>
                </div>
            </div>
        </form>

        <div class="hero-stats">
            <div><strong>250+</strong><span>Partner restaurants</span></div>
            <div><strong>12k</strong><span>Reservations made</span></div>
            <div><strong>4.8</strong><span>Average rating</span></div>
        </div>
    </div>
</section>

{{-- FEATURED RESTAURANTS --}}
<section class="section" id="featured">
    <div class="container">
        <x-section-title eyebrow="Top picks" title="Featured Restaurants" subtitle="Hand-picked places loved by our community for their food, service and atmosphere." />
        <div class="row g-4">
            @foreach ($featured as $restaurant)
                <div class="col-md-6 col-lg-4 reveal"><x-restaurant-card :restaurant="$restaurant" /></div>
            @endforeach
        </div>
        <div class="text-center mt-5"><a href="{{ route('website.restaurants') }}" class="btn btn-green px-4">Browse all restaurants <i class="fa-solid fa-arrow-right ms-1"></i></a></div>
    </div>
</section>

{{-- POPULAR MEALS --}}
<section class="section section-alt" id="menu">
    <div class="container">
        <x-section-title eyebrow="Our favourites" title="Popular Meals" subtitle="The dishes our guests order the most. Pre-select them when you reserve." />
        <div class="row g-4">
            @foreach ($meals as $meal)
                <div class="col-sm-6 col-lg-3 reveal"><x-meal-card :meal="$meal" :show-restaurant="true" /></div>
            @endforeach
        </div>
    </div>
</section>

{{-- HOW IT WORKS --}}
<section class="section" id="how-it-works">
    <div class="container">
        <x-section-title eyebrow="Simple & fast" title="How It Works" subtitle="Four easy steps from craving to table." />
        <div class="row g-4">
            @foreach ([
                ['fa-magnifying-glass-location', 'Discover', 'Search restaurants by city, cuisine or rating.'],
                ['fa-calendar-check', 'Choose date & time', 'Pick your day, time and number of guests.'],
                ['fa-chair', 'Select your table', 'Choose the table that fits your group.'],
                ['fa-bowl-food', 'Pre-order & enjoy', 'Select your meals in advance and just show up.'],
            ] as $i => [$icon, $title, $text])
                <div class="col-sm-6 col-lg-3 reveal">
                    <div class="step">
                        <div class="icon"><i class="fa-solid {{ $icon }}"></i></div>
                        <div class="num">0{{ $i + 1 }}</div>
                        <h3 class="h5">{{ $title }}</h3>
                        <p class="text-muted small mb-0">{{ $text }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="cta-band mt-5 d-md-flex align-items-center justify-content-between gap-4 reveal">
            <div><h2 class="h3">Ready for your next great meal?</h2><p class="mb-3 mb-md-0 text-white-50">Create a free account and manage all your reservations in one place.</p></div>
            <div class="d-flex gap-2 flex-shrink-0"><a href="{{ route('website.register') }}" class="btn btn-accent">Get started</a><a href="{{ route('website.reservation') }}" class="btn btn-outline-light">Reserve a table</a></div>
        </div>
    </div>
</section>
@endsection
