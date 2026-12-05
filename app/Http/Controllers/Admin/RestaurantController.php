<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\DummyData;

class RestaurantController extends Controller
{
    public function index()
    {
        return view('admin.restaurants.index', ['restaurants' => DummyData::restaurants()]);
    }

    public function create()
    {
        return view('admin.restaurants.create');
    }

    public function edit(int $id)
    {
        abort_unless($restaurant = DummyData::restaurant($id), 404);

        return view('admin.restaurants.edit', compact('restaurant'));
    }
    // TODO backend : store(), update(), destroy()
}
