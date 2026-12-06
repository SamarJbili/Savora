<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = User::where('role', 'customer')->with('reservations')->latest()->get();

        return view('admin.customers.index', compact('customers'));
    }

    public function show(User $customer)
    {
        abort_unless($customer->role === 'customer', 404);

        $reservations = $customer->reservations()->with('restaurant')->orderByDesc('date')->get();

        return view('admin.customers.show', compact('customer', 'reservations'));
    }

    // Active ou désactive le compte d'un client
    public function toggle(User $customer)
    {
        // on ne désactive jamais un administrateur
        abort_unless($customer->role === 'customer', 403);

        $customer->update(['is_active' => !$customer->is_active]);

        return back()->with('success', 'Le compte de ' . $customer->name . ' est maintenant ' . ($customer->is_active ? 'actif' : 'inactif') . '.');
    }
}