@extends('layouts.app')

@section('title', 'Reserve a Table')

@section('content')
<section class="page-hero">
    <div class="container"><h1>Reserve a Table</h1><p>Five quick steps to secure your table and pre-order your meals.</p></div>
</section>

<section class="section pt-5" id="reservation-app">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                {{-- 1. Restaurant --}}
                <div class="res-card">
                    <h3><span class="n">1</span> Choose a restaurant</h3>
                    <select class="form-select" id="r-restaurant">
                        <option value="">Select a restaurant…</option>
                        @foreach ($restaurants as $r) <option value="{{ $r['id'] }}" @selected($selected === $r['id'])>{{ $r['name'] }} — {{ $r['location'] }}</option> @endforeach
                    </select>
                </div>

                {{-- 2. Date & time --}}
                <div class="res-card">
                    <h3><span class="n">2</span> Date &amp; time</h3>
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label" for="r-date">Reservation date</label>
                            <input type="date" id="r-date" class="form-control" value="{{ $prefill['date'] ?? '' }}" data-min-today>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Available times</label>
                            <div class="slot-grid" id="slotGrid" data-prefill="{{ $prefill['time'] ?? '' }}">
                                @foreach ($slots as $slot) <button type="button" class="slot" data-time="{{ $slot }}">{{ $slot }}</button> @endforeach
                            </div>
                            <small class="text-muted d-block mt-2">Crossed-out times are fully booked.</small>
                        </div>
                    </div>
                </div>

                {{-- 3. Guests --}}
                <div class="res-card">
                    <h3><span class="n">3</span> Number of guests</h3>
                    <div class="stepper" id="guestStepper" data-value="{{ $prefill['guests'] ?? 2 }}">
                        <button type="button" data-step="-1" aria-label="Fewer guests"><i class="fa-solid fa-minus"></i></button>
                        <output id="guestCount">{{ $prefill['guests'] ?? 2 }}</output>
                        <button type="button" data-step="1" aria-label="More guests"><i class="fa-solid fa-plus"></i></button>
                    </div>
                    <span class="text-muted ms-2">guests (max. 10)</span>
                </div>

                {{-- 4. Table --}}
                <div class="res-card">
                    <h3><span class="n">4</span> Choose a table</h3>
                    <div id="tableGrid" class="table-grid"><p class="text-muted mb-0">Select a restaurant first.</p></div>
                </div>

                {{-- 5. Meals --}}
                <div class="res-card">
                    <h3><span class="n">5</span> Select meals in advance <small class="text-muted fw-normal fs-6">(optional)</small></h3>
                    <div id="mealList"><p class="text-muted mb-0">Select a restaurant to see its menu.</p></div>
                </div>

                <div class="res-card">
                    <label class="form-label" for="r-notes">Special requests</label>
                    <textarea id="r-notes" rows="3" class="form-control" placeholder="Allergies, birthday, high chair…"></textarea>
                </div>
            </div>

            {{-- Summary --}}
            <div class="col-lg-4">
                <aside class="summary sticky-side" id="summary">
                    <h3 class="mb-3"><i class="fa-solid fa-receipt me-2 text-warning"></i>Reservation summary</h3>
                    <div class="line"><span>Restaurant</span><strong id="sum-restaurant">—</strong></div>
                    <div class="line"><span>Date</span><strong id="sum-date">—</strong></div>
                    <div class="line"><span>Time</span><strong id="sum-time">—</strong></div>
                    <div class="line"><span>Guests</span><strong id="sum-guests">2</strong></div>
                    <div class="line"><span>Table</span><strong id="sum-table">—</strong></div>
                    <div class="meals-list" id="sum-meals"><em class="text-white-50">No meals selected</em></div>
                    <div class="line total"><span class="text-white">Meals total</span><strong id="sum-total">0.00 TND</strong></div>
                    <div class="alert alert-warning d-none py-2 small" id="formError"></div>
                    <button class="btn btn-accent w-100 py-3 mt-2" id="confirmBtn"><i class="fa-solid fa-check me-1"></i> Confirm Reservation</button>
                    <p class="small text-white-50 mt-3 mb-0 text-center">Free cancellation up to 2 hours before. Meals are paid at the restaurant.</p>
                </aside>
            </div>
        </div>
    </div>
</section>

{{-- Success modal --}}
<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content border-0 rounded-4 text-center p-4">
        <div class="mx-auto mb-3 rounded-circle bg-success-subtle text-success d-grid" style="width:80px;height:80px;place-items:center;font-size:2rem"><i class="fa-solid fa-check"></i></div>
        <h2 class="h3">Reservation confirmed!</h2>
        <p class="text-muted mb-1">Your reference</p><p class="fw-bold fs-5 text-accent" id="refCode">RSV-00000</p>
        <p class="small text-muted">A confirmation will be sent by email once the backend is connected.</p>
        <a href="{{ route('website.reservations') }}" class="btn btn-green">View my reservations</a>
    </div></div>
</div>

<script type="application/json" id="reservation-data">@json(['restaurants' => $restaurants, 'selected' => $selected])</script>
@endsection

@push('scripts')
<script src="{{ asset('js/reservation.js') }}"></script>
@endpush
