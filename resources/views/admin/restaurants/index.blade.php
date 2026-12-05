@extends('layouts.admin')
@section('title', 'Restaurants')

@section('content')
<x-admin.page-header title="Restaurants" subtitle="Manage all restaurants of the platform.">
    <a href="{{ route('admin.restaurants.create') }}" class="btn btn-accent"><i class="fa-solid fa-plus me-1"></i> Add restaurant</a>
</x-admin.page-header>

<div class="panel" data-datatable data-page-size="6">
    <div class="dt-toolbar">
        <div class="search"><i class="fa-solid fa-magnifying-glass"></i><input type="search" class="form-control" placeholder="Search restaurants…" data-dt-search></div>
        <select class="form-select" data-dt-filter="3"><option value="">All cuisines</option>@foreach (collect($restaurants)->pluck('cuisine')->unique() as $c)<option>{{ $c }}</option>@endforeach</select>
        <select class="form-select" data-dt-filter="5"><option value="">All statuses</option><option value="active">Active</option><option value="inactive">Inactive</option></select>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Restaurant</th><th>Location</th><th>Contact</th><th>Cuisine</th><th>Rating</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @foreach ($restaurants as $r)
                    <tr data-row>
                        <td><div class="d-flex align-items-center gap-3"><img class="thumb" src="{{ $r['image'] }}" alt="" onerror="this.onerror=null;this.src='{{ asset('images/placeholder.svg') }}'"><div><strong>{{ $r['name'] }}</strong><div class="small text-muted">ID #{{ $r['id'] }}</div></div></div></td>
                        <td>{{ $r['location'] }}</td>
                        <td><div class="small">{{ $r['phone'] }}</div><div class="small text-muted">{{ $r['email'] }}</div></td>
                        <td>{{ $r['cuisine'] }}</td>
                        <td><i class="fa-solid fa-star text-warning"></i> {{ $r['rating'] }}</td>
                        <td data-value="{{ $r['status'] }}"><x-admin.status-badge :status="$r['status']" /></td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('website.restaurant', $r['id']) }}" target="_blank" class="action-btn" title="View on site"><i class="fa-regular fa-eye"></i></a>
                            <a href="{{ route('admin.restaurants.edit', $r['id']) }}" class="action-btn" title="Edit"><i class="fa-solid fa-pen"></i></a>
                            <button class="action-btn danger" data-delete data-name="{{ $r['name'] }}" title="Delete"><i class="fa-solid fa-trash"></i></button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="dt-footer"><span data-dt-info></span><ul class="pagination" data-dt-pager></ul></div>
</div>
@endsection
