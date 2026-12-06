@extends('layouts.admin')
@section('title', 'Reservations')

@section('content')
<x-admin.page-header title="Reservations" subtitle="Review and manage all customer reservations." />

<div class="panel" data-datatable data-page-size="8">
    <div class="dt-toolbar">
        <div class="search"><i class="fa-solid fa-magnifying-glass"></i><input type="search" class="form-control" placeholder="Search code, customer…" data-dt-search></div>
        <input type="date" class="form-control" data-dt-date="3" title="Filter by date">
        <select class="form-select" data-dt-filter="2"><option value="">All restaurants</option>@foreach ($restaurants as $r)<option>{{ $r->name }}</option>@endforeach</select>
        <select class="form-select" data-dt-filter="5"><option value="">All statuses</option>@foreach (['pending', 'confirmed', 'rejected', 'cancelled'] as $s)<option value="{{ $s }}">{{ ucfirst($s) }}</option>@endforeach</select>
        <button class="btn btn-outline-green" data-dt-reset><i class="fa-solid fa-rotate-left me-1"></i> Reset</button>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Code</th><th>Customer</th><th>Restaurant</th><th>Date &amp; time</th><th>Guests / Table</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @foreach ($reservations as $r)
                    <tr data-row>
                        <td class="fw-semibold">{{ $r->code }}</td>
                        <td><div class="d-flex align-items-center gap-2"><img class="avatar" style="width:34px;height:34px" src="{{ asset('images/logo.svg') }}" alt="" onerror="this.onerror=null;this.src='{{ asset('images/logo.svg') }}'"><div><div>{{ $r->user->name }}</div><small class="text-muted">{{ $r->user->email }}</small></div></div></td>
                        <td>{{ $r->restaurant->name }}</td>
                        <td data-value="{{ $r->date }}">{{ date('d M Y', strtotime($r->date)) }}<div class="small text-muted">{{ $r->time }}</div></td>
                        <td>{{ $r->guests }} guests<div class="small text-muted">{{ $r->table->name }} ({{ $r->table->zone }})</div></td>
                        <td data-status-cell data-value="{{ $r->status }}"><x-admin.status-badge :status="$r->status" /></td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.reservations.show', $r) }}" class="action-btn" title="View details"><i class="fa-regular fa-eye"></i></a>
                            <form method="POST" action="{{ route('admin.reservations.status', $r) }}" class="d-inline">
                                @csrf
                                @method('PATCH')
                                @if ($r->status === 'pending')
                                    <button type="submit" name="status" value="confirmed" class="action-btn success" title="Confirm"><i class="fa-solid fa-check"></i></button>
                                    <button type="submit" name="status" value="rejected" class="action-btn danger" title="Reject"><i class="fa-solid fa-xmark"></i></button>
                                @endif
                                @if (in_array($r->status, ['pending', 'confirmed']))
                                    <button type="submit" name="status" value="cancelled" class="action-btn danger" title="Cancel"><i class="fa-solid fa-ban"></i></button>
                                @endif
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="dt-footer"><span data-dt-info></span><ul class="pagination" data-dt-pager></ul></div>
</div>
@endsection