<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\DummyData;

class TableController extends Controller
{
    public function index()
    {
        $restaurants = DummyData::restaurants();
        $tables = array_map(fn ($t) => $t + ['restaurant' => $restaurants[$t['restaurant_id']]['name']], DummyData::tables());

        return view('admin.tables.index', compact('tables', 'restaurants'));
    }
    // TODO backend : store(), update(), destroy()
}
