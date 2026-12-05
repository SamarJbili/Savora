@extends('layouts.admin')
@section('title', 'Meals & Menu')

@section('content')
<x-admin.page-header title="Meals & Menu" subtitle="Manage the dishes offered by each restaurant.">
    <a href="{{ route('admin.meals.create') }}" class="btn btn-accent"><i class="fa-solid fa-plus me-1"></i> Add meal</a>
</x-admin.page-header>

<div class="panel" data-datatable data-page-size="8">
    <div class="dt-toolbar">
        <div class="search"><i class="fa-solid fa-magnifying-glass"></i><input type="search" class="form-control" placeholder="Search meals…" data-dt-search></div>
        <select class="form-select" data-dt-filter="1"><option value="">All restaurants</option>@foreach ($restaurants as $r)<option>{{ $r['name'] }}</option>@endforeach</select>
        <select class="form-select" data-dt-filter="2"><option value="">All categories</option>@foreach ($categories as $c)<option>{{ $c }}</option>@endforeach</select>
        <select class="form-select" data-dt-filter="4"><option value="">All availability</option><option value="available">Available</option><option value="unavailable">Unavailable</option></select>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Meal</th><th>Restaurant</th><th>Category</th><th>Price</th><th>Availability</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @foreach ($meals as $m)
                    <tr data-row>
                        <td><div class="d-flex align-items-center gap-3"><img class="thumb" src="{{ $m['image'] }}" alt="" onerror="this.onerror=null;this.src='{{ asset('images/placeholder.svg') }}'"><div><strong>{{ $m['name'] }}</strong><div class="small text-muted text-truncate" style="max-width:260px">{{ $m['description'] }}</div></div></div></td>
                        <td>{{ $m['restaurant'] }}</td>
                        <td>{{ $m['category'] }}</td>
                        <td class="fw-semibold">{{ number_format($m['price'], 2) }} TND</td>
                        <td data-value="{{ $m['available'] ? 'available' : 'unavailable' }}">
                            <div class="form-check form-switch d-flex align-items-center gap-2"><input class="form-check-input" type="checkbox" data-switch data-on="available" data-off="unavailable" @checked($m['available'])><span class="small" data-switch-label>{{ $m['available'] ? 'available' : 'unavailable' }}</span></div>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.meals.edit', $m['id']) }}" class="action-btn" title="Edit"><i class="fa-solid fa-pen"></i></a>
                            <button class="action-btn danger" data-delete data-name="{{ $m['name'] }}" title="Delete"><i class="fa-solid fa-trash"></i></button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="dt-footer"><span data-dt-info></span><ul class="pagination" data-dt-pager></ul></div>
</div>
@endsection
