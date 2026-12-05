@extends('layouts.admin')
@section('title', 'Customers')

@section('content')
<x-admin.page-header title="Customers" subtitle="Registered customers of the platform." />

<div class="panel" data-datatable data-page-size="8">
    <div class="dt-toolbar">
        <div class="search"><i class="fa-solid fa-magnifying-glass"></i><input type="search" class="form-control" placeholder="Search customers…" data-dt-search></div>
        <select class="form-select" data-dt-filter="4"><option value="">All accounts</option><option value="active">Active</option><option value="inactive">Inactive</option></select>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Customer</th><th>Phone</th><th>Joined</th><th>Reservations</th><th>Account</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @foreach ($customers as $c)
                    <tr data-row>
                        <td><div class="d-flex align-items-center gap-3"><img class="avatar" src="{{ $c['avatar'] }}" alt="" onerror="this.onerror=null;this.src='{{ asset('images/logo.svg') }}'"><div><strong>{{ $c['name'] }}</strong><div class="small text-muted">{{ $c['email'] }}</div></div></div></td>
                        <td>{{ $c['phone'] }}</td>
                        <td>{{ date('d M Y', strtotime($c['joined'])) }}</td>
                        <td><span class="badge text-bg-light">{{ $c['reservations_count'] }}</span></td>
                        <td data-value="{{ $c['active'] ? 'active' : 'inactive' }}"><div class="form-check form-switch d-flex align-items-center gap-2"><input class="form-check-input" type="checkbox" data-switch data-on="active" data-off="inactive" @checked($c['active'])><span class="small" data-switch-label>{{ $c['active'] ? 'active' : 'inactive' }}</span></div></td>
                        <td class="text-end"><a href="{{ route('admin.customers.show', $c['id']) }}" class="action-btn" title="View profile"><i class="fa-regular fa-eye"></i></a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="dt-footer"><span data-dt-info></span><ul class="pagination" data-dt-pager></ul></div>
</div>
@endsection
