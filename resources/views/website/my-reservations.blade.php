@extends('layouts.app')

@section('title', 'My Reservations')

@php
    $today = date('Y-m-d');
    $isUpcoming = fn ($r) => $r['date'] >= $today && in_array($r['status'], ['pending', 'confirmed']);
    $upcoming = array_values(array_filter($reservations, $isUpcoming));
    $past = array_values(array_filter($reservations, fn ($r) => ! $isUpcoming($r)));
@endphp

@section('content')
<section class="page-hero"><div class="container"><h1>My Reservations</h1><p>Review, track and manage your bookings.</p></div></section>

<section class="section pt-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <ul class="nav nav-pills-site" role="tablist">
                <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-upcoming" type="button">Current ({{ count($upcoming) }})</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-past" type="button">Previous ({{ count($past) }})</button></li>
            </ul>
            <a href="{{ route('website.reservation') }}" class="btn btn-accent"><i class="fa-solid fa-plus me-1"></i> New reservation</a>
        </div>

        <div class="tab-content">
            @foreach ([['tab-upcoming', $upcoming, true, 'You have no upcoming reservations.'], ['tab-past', $past, false, 'No previous reservations yet.']] as [$id, $list, $current, $empty])
                <div class="tab-pane fade {{ $current ? 'show active' : '' }}" id="{{ $id }}">
                    @forelse ($list as $r)
                        <article class="booking-card" data-booking="{{ $r['id'] }}">
                            <div class="thumb"><img src="{{ $r['restaurant']['image'] }}" alt="{{ $r['restaurant']['name'] }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/placeholder.svg') }}'"></div>
                            <div class="content">
                                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                                    <div>
                                        <h3 class="h5 mb-0"><a href="{{ route('website.restaurant', $r['restaurant_id']) }}" class="text-decoration-none">{{ $r['restaurant']['name'] }}</a></h3>
                                        <small class="text-muted">Ref. {{ $r['code'] }}</small>
                                    </div>
                                    <span class="status status-{{ $r['status'] }}" data-status>{{ $r['status'] }}</span>
                                </div>
                                <div class="booking-meta mb-3">
                                    <span><i class="fa-regular fa-calendar"></i>{{ date('D, d M Y', strtotime($r['date'])) }}</span>
                                    <span><i class="fa-regular fa-clock"></i>{{ $r['time'] }}</span>
                                    <span><i class="fa-solid fa-user-group"></i>{{ $r['guests'] }} guests</span>
                                    <span><i class="fa-solid fa-chair"></i>{{ $r['table'] }}</span>
                                </div>
                                <div class="mb-3">
                                    <small class="text-muted d-block mb-1">Selected meals</small>
                                    @forelse ($r['meals'] as $m) <span class="chip">{{ $m['qty'] }}× {{ $m['name'] }}</span> @empty <span class="text-muted small">No meals pre-ordered</span> @endforelse
                                </div>
                                <div class="d-flex gap-2 flex-wrap" data-actions>
                                    <a href="{{ route('website.restaurant', $r['restaurant_id']) }}" class="btn btn-outline-green btn-sm">View restaurant</a>
                                    @if ($current)
                                        <button class="btn btn-outline-danger btn-sm" data-cancel="{{ $r['id'] }}" data-name="{{ $r['restaurant']['name'] }}"><i class="fa-solid fa-xmark me-1"></i> Cancel reservation</button>
                                    @else
                                        <a href="{{ route('website.reservation', $r['restaurant_id']) }}" class="btn btn-accent btn-sm">Book again</a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="empty-state"><i class="fa-regular fa-calendar-xmark"></i><p>{{ $empty }}</p></div>
                    @endforelse
                </div>
            @endforeach
        </div>
    </div>
</section>

<div class="modal fade" id="cancelModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content border-0 rounded-4 p-3">
        <div class="modal-body text-center">
            <i class="fa-solid fa-triangle-exclamation text-danger fs-1 mb-3"></i>
            <h2 class="h4">Cancel this reservation?</h2>
            <p class="text-muted">Your table at <strong id="cancelName"></strong> will be released.</p>
            <div class="d-flex gap-2 justify-content-center"><button class="btn btn-outline-green" data-bs-dismiss="modal">Keep it</button><button class="btn btn-danger" id="cancelConfirm">Yes, cancel</button></div>
        </div>
    </div></div>
</div>
@endsection
