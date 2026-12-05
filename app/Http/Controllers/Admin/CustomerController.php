<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\DummyData;

class CustomerController extends Controller
{
    public function index()
    {
        $reservations = DummyData::reservations();
        $customers = array_map(fn ($c) => $c + ['reservations_count' => count(array_filter($reservations, fn ($r) => $r['customer_id'] === $c['id']))], DummyData::customers());

        return view('admin.customers.index', ['customers' => array_values($customers)]);
    }

    public function show(int $id)
    {
        abort_unless($customer = DummyData::customers()[$id] ?? null, 404);
        $reservations = array_values(array_filter(DummyData::reservations(), fn ($r) => $r['customer_id'] === $id));

        return view('admin.customers.show', compact('customer', 'reservations'));
    }
}
