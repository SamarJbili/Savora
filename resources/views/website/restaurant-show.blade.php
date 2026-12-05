@extends('layouts.app')

@section('title', $restaurant['name'])
@section('body_class', 'nav-solid')

@section('content')
<section class="section pb-0 pt-4">
    <div class="container">
        <nav class="small mb-3 breadcrumb-lite"><a href="{{ route('website.restaurants') }}">Restaurants</a> <i class="fa-solid fa-angle-right mx-1 text-muted"></i> {{ $restaurant['name'] }}</nav>
        <div class="gallery">
            @foreach (array_merge([$restaurant['image']], array_slice($restaurant['gallery'], 0, 2)) as $img)
                <img src="{{ $img }}" alt="{{ $restaurant['name'] }}" onerror="this.onerror=null;this.src='{{ asset('images/placeholder.svg') }}'">
            @endforeach
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                    <div>
                        <span class="badge text-bg-success rounded-pill mb-2">{{ $restaurant['cuisine'] }}</span>
                        <h1 class="display-6 fw-bold mb-1">{{ $restaurant['name'] }}</h1>
                        <p class="location mb-0"><i class="fa-solid fa-location-dot"></i> {{ $restaurant['address'] }}</p>
                    </div>
                    <div class="text-end"><x-rating :value="$restaurant['rating']" :reviews="$restaurant['reviews']" class="fs-5" /><div class="price-range">{{ $restaurant['price_range'] }}</div></div>
                </div>
                <p class="mt-4 lead fs-6 text-muted">{{ $restaurant['description'] }}</p>

                <hr class="my-5">
                <h2 class="h3 mb-4">Menu</h2>
                <div class="menu-tabs" id="menuTabs">
                    <button class="btn active" data-category="all">All</button>
                    @foreach ($meals->keys() as $cat) <button class="btn" data-category="{{ $cat }}">{{ $cat }}</button> @endforeach
                </div>
                @foreach ($meals as $category => $items)
                    <div class="menu-section mb-4" data-category="{{ $category }}">
                        <h3 class="h5 text-accent mb-3">{{ $category }}</h3>
                        <div class="row g-3">
                            @foreach ($items as $meal)
                                <div class="col-sm-6"><x-meal-card :meal="$meal" /></div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="col-lg-4">
                <div class="sticky-side d-grid gap-4">
                    <div class="info-card">
                        <h3 class="h5 mb-3">Opening hours</h3>
                        <ul>
                            @foreach ($restaurant['hours'] as [$days, $time]) <li><i class="fa-regular fa-clock"></i><span class="flex-fill">{{ $days }}</span><strong>{{ $time }}</strong></li> @endforeach
                        </ul>
                        <h3 class="h5 mt-4 mb-3">Contact</h3>
                        <ul>
                            <li><i class="fa-solid fa-location-dot"></i> {{ $restaurant['address'] }}</li>
                            <li><i class="fa-solid fa-phone"></i> {{ $restaurant['phone'] }}</li>
                            <li><i class="fa-solid fa-envelope"></i> {{ $restaurant['email'] }}</li>
                        </ul>
                        <a href="{{ route('website.reservation', $restaurant['id']) }}" class="btn btn-accent w-100 mt-3 py-2"><i class="fa-solid fa-calendar-check me-1"></i> Reserve a Table</a>
                    </div>
                    <div class="map-box"><span><i class="fa-solid fa-map-pin text-accent"></i> {{ $restaurant['location'] }}</span></div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
