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
                        <td><div class="d-flex align-items-center gap-3"><img class="avatar" src="{{ asset('images/logo.svg') }}" alt="" onerror="this.onerror=null;this.src='{{ asset('images/logo.svg') }}'"><div><strong>{{ $c->name }}</strong><div class="small text-muted">{{ $c->email }}</div></div></div></td>
                        <td>{{ $c->phone ?? '—' }}</td>
                        <td>{{ $c->created_at->format('d M Y') }}</td>
                        <td><span class="badge text-bg-light">{{ $c->reservations->count() }}</span></td>
                        <td data-value="{{ $c->is_active ? 'active' : 'inactive' }}">
                            <form method="POST" action="{{ route('admin.customers.toggle', $c) }}" class="form-check form-switch d-flex align-items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <input class="form-check-input" type="checkbox" onchange="this.form.submit()" @checked($c->is_active)>
                                <span class="small">{{ $c->is_active ? 'active' : 'inactive' }}</span>
                            </form>
                        </td>
                        <td class="text-end"><a href="{{ route('admin.customers.show', $c) }}" class="action-btn" title="View profile"><i class="fa-regular fa-eye"></i></a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="dt-footer"><span data-dt-info></span><ul class="pagination" data-dt-pager></ul></div>
</div>
@endsection