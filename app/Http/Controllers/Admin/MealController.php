<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\DummyData;

class MealController extends Controller
{
    public function index()
    {
        $restaurants = DummyData::restaurants();
        $meals = array_map(fn ($m) => $m + ['restaurant' => $restaurants[$m['restaurant_id']]['name']], DummyData::meals());

        return view('admin.meals.index', ['meals' => $meals, 'restaurants' => $restaurants, 'categories' => DummyData::categories()]);
    }

    public function create()
    {
        return view('admin.meals.create', ['restaurants' => DummyData::restaurants(), 'categories' => DummyData::categories()]);
    }

    public function edit(int $id)
    {
        $meal = collect(DummyData::meals())->firstWhere('id', $id);
        abort_unless($meal, 404);

        return view('admin.meals.edit', ['meal' => $meal, 'restaurants' => DummyData::restaurants(), 'categories' => DummyData::categories()]);
    }
}
