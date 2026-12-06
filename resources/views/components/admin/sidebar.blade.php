@php
    $items = [
        ['Overview', null],
        ['Dashboard', 'fa-gauge-high', 'admin.dashboard', 'admin.dashboard'],
        ['Management', null],
        ['Restaurants', 'fa-utensils', 'admin.restaurants.index', 'admin.restaurants.*'],
        ['Tables', 'fa-chair', 'admin.tables.index', 'admin.tables.*'],
        ['Meals & Menu', 'fa-bowl-food', 'admin.meals.index', 'admin.meals.*'],
        ['Reservations', 'fa-calendar-check', 'admin.reservations.index', 'admin.reservations.*'],
        ['Customers', 'fa-users', 'admin.customers.index', 'admin.customers.*'],
        ['Account', null],
        ['My Profile', 'fa-user-gear', 'admin.profile', 'admin.profile'],
    ];
@endphp
<aside class="sidebar" id="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="brand"><img src="{{ asset('images/logo.svg') }}" width="34" height="34" alt=""> Savora<span>.</span></a>
    <nav>
        @foreach ($items as $item)
            @if ($item[1] === null)
                <div class="nav-label">{{ $item[0] }}</div>
            @else
                <a href="{{ route($item[2]) }}" class="nav-link {{ request()->routeIs($item[3]) ? 'active' : '' }}"><i class="fa-solid {{ $item[1] }}"></i> {{ $item[0] }}
                    @if ($item[2] === 'admin.reservations.index') <span class="count">5</span> @endif
                </a>
            @endif
        @endforeach
    </nav>
    <div class="sidebar-foot">
        <a href="{{ route('website.index') }}" class="nav-link" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i> View website</a>
               <form method="POST" action="{{ route('website.logout') }}">
            @csrf
            <button type="submit" class="nav-link w-100 border-0 bg-transparent"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
        </form>
    </div>
</aside>
