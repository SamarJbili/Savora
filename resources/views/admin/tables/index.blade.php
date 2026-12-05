@extends('layouts.admin')
@section('title', 'Tables')

@section('content')
<x-admin.page-header title="Tables" subtitle="Manage the tables of each restaurant.">
    <button class="btn btn-accent" data-bs-toggle="modal" data-bs-target="#tableModal"><i class="fa-solid fa-plus me-1"></i> Add table</button>
</x-admin.page-header>

<div class="panel" data-datatable data-page-size="10">
    <div class="dt-toolbar">
        <div class="search"><i class="fa-solid fa-magnifying-glass"></i><input type="search" class="form-control" placeholder="Search tables…" data-dt-search></div>
        <select class="form-select" data-dt-filter="1"><option value="">All restaurants</option>@foreach ($restaurants as $r)<option>{{ $r['name'] }}</option>@endforeach</select>
        <select class="form-select" data-dt-filter="4"><option value="">All availability</option><option value="available">Available</option><option value="unavailable">Unavailable</option></select>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Table</th><th>Restaurant</th><th>Capacity</th><th>Zone</th><th>Availability</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @foreach ($tables as $t)
                    <tr data-row>
                        <td><strong><i class="fa-solid fa-chair text-accent me-2"></i>{{ $t['name'] }}</strong></td>
                        <td>{{ $t['restaurant'] }}</td>
                        <td>{{ $t['capacity'] }} seats</td>
                        <td>{{ $t['zone'] }}</td>
                        <td data-value="{{ $t['available'] ? 'available' : 'unavailable' }}">
                            <div class="form-check form-switch d-flex align-items-center gap-2"><input class="form-check-input" type="checkbox" data-switch data-on="available" data-off="unavailable" @checked($t['available'])><span class="small" data-switch-label>{{ $t['available'] ? 'available' : 'unavailable' }}</span></div>
                        </td>
                        <td class="text-end text-nowrap">
                            <button class="action-btn"
                                data-bs-toggle="modal"
                                data-bs-target="#tableModal"
                                title="Edit"
                                data-fill="{{ json_encode([
                                'name' => $t['name'],
                                'restaurant_id' => $t['restaurant_id'],
                                'capacity' => $t['capacity'],
                                'zone' => $t['zone'],
                                'available' => $t['available']], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG) }}">
                                <i class="fa-solid fa-pen"></i>
                        </button>
                            <button class="action-btn danger" data-delete data-name="Table {{ $t['name'] }} — {{ $t['restaurant'] }}" title="Delete"><i class="fa-solid fa-trash"></i></button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="dt-footer"><span data-dt-info></span><ul class="pagination" data-dt-pager></ul></div>
</div>

<div class="modal fade" id="tableModal" tabindex="-1" aria-hidden="true" data-fill-modal data-add-title="Add a table" data-edit-title="Edit table">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content border-0 rounded-4">
        <form action="#" method="POST" data-demo-form data-message="Table saved (demo)." novalidate>
            @csrf
            <div class="modal-header border-0"><h5 class="modal-title">Add a table</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12"><label class="form-label" for="t-restaurant">Restaurant</label><select class="form-select" id="t-restaurant" name="restaurant_id" required><option value="">Select…</option>@foreach ($restaurants as $r)<option value="{{ $r['id'] }}">{{ $r['name'] }}</option>@endforeach</select></div>
                    <div class="col-6"><label class="form-label" for="t-name">Table name</label><input class="form-control" id="t-name" name="name" placeholder="T7" required></div>
                    <div class="col-6"><label class="form-label" for="t-capacity">Capacity</label><input type="number" min="1" max="20" class="form-control" id="t-capacity" name="capacity" value="2" required></div>
                    <div class="col-12"><label class="form-label" for="t-zone">Zone</label><select class="form-select" id="t-zone" name="zone"><option>Indoor</option><option>Window</option><option>Terrace</option><option>Private room</option></select></div>
                    <div class="col-12"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="t-available" name="available" checked><label class="form-check-label" for="t-available">Table is available</label></div></div>
                </div>
            </div>
            <div class="modal-footer border-0"><button type="button" class="btn btn-outline-green" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-accent">Save table</button></div>
        </form>
    </div></div>
</div>
@endsection
