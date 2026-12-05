<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\DummyData;

class ReservationController extends Controller
{
    public function index()
    {
        return view('admin.reservations.index', ['reservations' => DummyData::reservations(), 'restaurants' => DummyData::restaurants()]);
    }

    public function show(int $id)
    {
        $reservation = collect(DummyData::reservations())->firstWhere('id', $id);
        abort_unless($reservation, 404);

        return view('admin.reservations.show', compact('reservation'));
    }
    // TODO backend : confirm(), reject(), cancel()
}
