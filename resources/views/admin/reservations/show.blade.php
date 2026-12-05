@extends('layouts.admin')
@section('title', 'Reservation '.$reservation['code'])

@section('content')
<x-admin.page-header :title="'Reservation '.$reservation['code']" subtitle="Full details of the reservation.">
    <a href="{{ route('admin.reservations.index') }}" class="btn btn-outline-green"><i class="fa-solid fa-arrow-left me-1"></i> Back</a>
</x-admin.page-header>

<div class="row g-4" data-status-scope>
    <div class="col-lg-8">
        <div class="panel mb-4">
            <div class="panel-head"><h5>Reservation</h5><x-admin.status-badge :status="$reservation['status']" /></div>
            <div class="row g-4">
                <div class="col-md-5"><img class="thumb-lg" src="{{ $reservation['restaurant']['image'] }}" alt="" onerror="this.onerror=null;this.src='{{ asset('images/placeholder.svg') }}'"></div>
                <div class="col-md-7">
                    <ul class="detail-list">
                        <li><span>Restaurant</span><strong>{{ $reservation['restaurant']['name'] }}</strong></li>
                        <li><span>Date</span><strong>{{ date('l, d M Y', strtotime($reservation['date'])) }}</strong></li>
                        <li><span>Time</span><strong>{{ $reservation['time'] }}</strong></li>
                        <li><span>Guests</span><strong>{{ $reservation['guests'] }}</strong></li>
                        <li><span>Table</span><strong>{{ $reservation['table'] }}</strong></li>
                    </ul>
                </div>
            </div>
            @if ($reservation['notes']) <div class="alert alert-warning mt-4 mb-0"><i class="fa-regular fa-note-sticky me-2"></i>{{ $reservation['notes'] }}</div> @endif
        </div>

        <div class="panel">
            <div class="panel-head"><h5>Ordered meals</h5></div>
            <div class="table-responsive"><table class="table">
                <thead><tr><th>Meal</th><th>Qty</th><th>Unit price</th><th class="text-end">Subtotal</th></tr></thead>
                <tbody>
                    @php $total = 0; @endphp
                    @forelse ($reservation['meals'] as $m) @php $total += $m['qty'] * $m['price']; @endphp
                        <tr><td>{{ $m['name'] }}</td><td>{{ $m['qty'] }}</td><td>{{ number_format($m['price'], 2) }} TND</td><td class="text-end">{{ number_format($m['qty'] * $m['price'], 2) }} TND</td></tr>
                    @empty <tr><td colspan="4" class="text-center text-muted py-4">No meals pre-ordered.</td></tr> @endforelse
                    <tr><td colspan="3" class="text-end fw-bold">Total</td><td class="text-end fw-bold text-accent">{{ number_format($total, 2) }} TND</td></tr>
                </tbody>
            </table></div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="panel mb-4 text-center">
            <img class="avatar mb-3" style="width:84px;height:84px" src="{{ $reservation['customer']['avatar'] }}" alt="" onerror="this.onerror=null;this.src='{{ asset('images/logo.svg') }}'">
            <h5 class="mb-0">{{ $reservation['customer']['name'] }}</h5><p class="text-muted small">{{ $reservation['customer']['email'] }}<br>{{ $reservation['customer']['phone'] }}</p>
            <a href="{{ route('admin.customers.show', $reservation['customer_id']) }}" class="btn btn-outline-green btn-sm">View profile</a>
        </div>
        <div class="panel">
            <h5 class="mb-3">Actions</h5>
            <div class="d-grid gap-2">
                <button class="btn btn-green" data-action="confirm"><i class="fa-solid fa-check me-1"></i> Confirm reservation</button>
                <button class="btn btn-outline-danger" data-action="reject"><i class="fa-solid fa-xmark me-1"></i> Reject reservation</button>
                <button class="btn btn-outline-secondary" data-action="cancel"><i class="fa-solid fa-ban me-1"></i> Cancel reservation</button>
            </div>
        </div>
    </div>
</div>
@endsection
