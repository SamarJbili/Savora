<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Restaurant;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with(['user', 'restaurant', 'table'])->orderByDesc('date')->get();
        $restaurants = Restaurant::orderBy('name')->get();

        return view('admin.reservations.index', compact('reservations', 'restaurants'));
    }

    public function show(Reservation $reservation)
    {
        $reservation->load(['user', 'restaurant', 'table', 'items.meal']);

        return view('admin.reservations.show', compact('reservation'));
    }

    public function updateStatus(Request $request, Reservation $reservation)
    {
        $request->validate([
            'status' => 'required|in:confirmed,rejected,cancelled',
        ]);

        // statuts possibles après chaque statut
        $transitions = [
            'pending' => ['confirmed', 'rejected', 'cancelled'],
            'confirmed' => ['cancelled'],
            'rejected' => [],
            'cancelled' => [],
        ];

        if (!in_array($request->status, $transitions[$reservation->status] ?? [])) {
            return back()->with('error', 'Changement de statut impossible : ' . $reservation->status . ' → ' . $request->status . '.');
        }

        $reservation->update(['status' => $request->status]);

        return back()->with('success', 'Réservation ' . $reservation->code . ' : ' . $request->status . '.');
    }
}