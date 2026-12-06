<header class="topbar">
    <button class="icon-btn d-lg-none" id="sidebarToggle" aria-label="Toggle menu"><i class="fa-solid fa-bars"></i></button>
    <div class="search d-none d-md-block"><i class="fa-solid fa-magnifying-glass"></i><input type="search" class="form-control" placeholder="Search anything…"></div>
    <div class="ms-auto d-flex align-items-center gap-3">
        <div class="dropdown">
            <button class="icon-btn" data-bs-toggle="dropdown" aria-label="Notifications"><i class="fa-regular fa-bell"></i><span class="dot"></span></button>
            <div class="dropdown-menu dropdown-menu-end p-2" style="min-width:320px">
                <div class="px-2 py-1 fw-bold text-success">Notifications</div>
                @foreach ([['fa-calendar-plus', 'ico-orange', 'New reservation at Le Jasmin', '2 min ago'], ['fa-user-plus', 'ico-blue', 'New customer registered', '1 hour ago'], ['fa-ban', 'ico-yellow', 'Reservation RSV-01004 cancelled', '3 hours ago']] as [$i, $c, $t, $time])
                    <a href="{{ route('admin.reservations.index') }}" class="notif-item text-decoration-none text-reset"><span class="ico {{ $c }}"><i class="fa-solid {{ $i }}"></i></span><span><span class="d-block small fw-semibold">{{ $t }}</span><small class="text-muted">{{ $time }}</small></span></a>
                @endforeach
            </div>
        </div>
        <div class="dropdown">
            <button class="profile-btn" data-bs-toggle="dropdown">
                <img class="avatar" src="https://i.pravatar.cc/80?img=47" alt="Admin" onerror="this.onerror=null;this.src='{{ asset('images/logo.svg') }}'">
                <span class="d-none d-sm-block"><strong class="d-block lh-1">Admin Savora</strong><small class="text-muted">Administrator</small></span>
                <i class="fa-solid fa-chevron-down small text-muted"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('admin.profile') }}"><i class="fa-regular fa-user me-2"></i> My profile</a></li>
                <li><a class="dropdown-item" href="{{ route('website.index') }}"><i class="fa-solid fa-globe me-2"></i> View website</a></li>
                <li><hr class="dropdown-divider"></li>
                                <li>
                    <form method="POST" action="{{ route('website.logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
