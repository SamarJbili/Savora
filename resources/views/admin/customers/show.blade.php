@extends('layouts.admin')
@section('title', $customer['name'])

@section('content')
<x-admin.page-header title="Customer profile" subtitle="Account details and reservation history.">
    <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-green"><i class="fa-solid fa-arrow-left me-1"></i> Back</a>
</x-admin.page-header>

<div class="row g-4" data-row>
    <div class="col-lg-4">
        <div class="panel text-center">
            <img class="avatar mb-3" style="width:100px;height:100px" src="{{ $customer['avatar'] }}" alt="" onerror="this.onerror=null;this.src='{{ asset('images/logo.svg') }}'">
            <h4 class="mb-0">{{ $customer['name'] }}</h4>
            <p class="text-muted">{{ $customer['email'] }}</p>
            <ul class="detail-list text-start mb-3">
                <li><span>Phone</span><strong>{{ $customer['phone'] }}</strong></li>
                <li><span>Member since</span><strong>{{ date('d M Y', strtotime($customer['joined'])) }}</strong></li>
                <li><span>Reservations</span><strong>{{ count($reservations) }}</strong></li>
            </ul>
            <div class="form-check form-switch d-flex justify-content-center align-items-center gap-2">
                <input class="form-check-input" type="checkbox" id="accountSwitch" data-switch data-on="active" data-off="inactive" @checked($customer['active'])>
                <label for="accountSwitch" class="form-check-label">Account <strong data-switch-label>{{ $customer['active'] ? 'active' : 'inactive' }}</strong></label>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="panel">
            <div class="panel-head"><h5>Reservation history</h5></div>
            <div class="table-responsive"><table class="table">
                <thead><tr><th>Code</th><th>Restaurant</th><th>Date</th><th>Guests</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse ($reservations as $r)
                        <tr><td class="fw-semibold">{{ $r['code'] }}</td><td>{{ $r['restaurant']['name'] }}</td><td>{{ date('d M Y', strtotime($r['date'])) }} · {{ $r['time'] }}</td><td>{{ $r['guests'] }}</td>
                            <td><x-admin.status-badge :status="$r['status']" /></td>
                            <td class="text-end"><a href="{{ route('admin.reservations.show', $r['id']) }}" class="action-btn"><i class="fa-regular fa-eye"></i></a></td></tr>
                    @empty <tr><td colspan="6" class="text-center text-muted py-4">No reservations yet.</td></tr> @endforelse
                </tbody>
            </table></div>
        </div>
    </div>
</div>
@endsection
