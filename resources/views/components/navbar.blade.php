
<nav class="navbar navbar-expand-lg site-navbar fixed-top" id="siteNavbar">
    <div class="container">
        <a class="navbar-brand" href="{{ route('website.index') }}">
            <img src="{{ asset('images/logo.svg') }}" alt="" width="34" height="34">
            Savora<span>.</span>
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#mainNav"
            aria-controls="mainNav" aria-expanded="false"
            aria-label="Toggle navigation">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">

            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-2">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('website.index') ? 'active' : '' }}"
                       href="{{ route('website.index') }}">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('website.restaurants', 'website.restaurant') ? 'active' : '' }}"
                       href="{{ route('website.restaurants') }}">Restaurants</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('website.index') }}#menu">Menu</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('website.reservations') ? 'active' : '' }}"
                       href="{{ route('website.reservations') }}">My Reservations</a>
                </li>
            </ul>

            <div class="d-flex gap-2 align-items-center">

                {{-- Visiteur non connecté --}}
                @guest
                    <a href="{{ route('website.login') }}"
                       class="btn btn-link nav-login {{ request()->routeIs('website.login') ? 'active' : '' }}">
                        Login
                    </a>

                    <a href="{{ route('website.register') }}"
                       class="btn btn-accent btn-sm px-3">
                        Register
                    </a>
                @endguest

                {{-- Utilisateur connecté --}}
                @auth
                    <span class="fw-semibold">
                        {{ auth()->user()->name }}
                    </span>

                    {{-- Lien visible uniquement pour l'administrateur --}}
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                           class="btn btn-outline-dark btn-sm">
                            Admin
                        </a>
                    @endif

                    {{-- Déconnexion --}}
                    <form method="POST" action="{{ route('website.logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-accent btn-sm px-3">
                            Logout
                        </button>
                    </form>
                @endauth

            </div>
        </div>
    </div>
</nav>
