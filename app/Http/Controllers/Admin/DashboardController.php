<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\DummyData;

class DashboardController extends Controller
{
    public function index()
    {
        $reservations = DummyData::reservations();
        $count = fn (string $s) => count(array_filter($reservations, fn ($r) => $r['status'] === $s));

        $days = [];
        $dayValues = [];
        for ($i = 13; $i >= 0; $i--) {
            $days[] = date('d M', strtotime("-$i days"));
            $dayValues[] = 8 + (($i * 7) % 13);
        }

        return view('admin.dashboard', [
            'stats' => [
                'reservations' => count($reservations) + 1240,
                'restaurants' => count(DummyData::restaurants()),
                'customers' => count(DummyData::customers()) + 312,
                'meals' => count(DummyData::meals()),
                'pending' => $count('pending'),
                'confirmed' => $count('confirmed'),
            ],
            'chart' => [
                'days' => $days, 'dayValues' => $dayValues,
                'months' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                'monthValues' => [120, 135, 150, 142, 190, 230, 260, 280, 210, 195, 220, 250],
                'status' => [$count('confirmed'), $count('pending'), $count('cancelled'), $count('rejected')],
            ],
            'recent' => array_slice(array_reverse($reservations), 0, 6),
        ]);
    }
}
