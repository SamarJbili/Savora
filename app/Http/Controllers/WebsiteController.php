<?php

namespace App\Http\Controllers;

use App\Support\DummyData;
use Illuminate\Http\Request;

/**
 * Contrôleur du site public (frontend uniquement).
 * Chaque méthode ne fait que renvoyer une vue avec des données factices.
 * TODO backend : remplacer DummyData par les modèles Eloquent.
 */
class WebsiteController extends Controller
{
    public function index()
    {
        $restaurants = array_slice(array_filter(DummyData::restaurants(), fn ($r) => $r['status'] === 'active'), 0, 3);

        return view('website.home', [
            'featured' => $restaurants,
            'meals' => DummyData::popularMeals(8),
            'cities' => array_values(array_unique(array_column(DummyData::restaurants(), 'city'))),
            'slots' => DummyData::timeSlots(),
        ]);
    }

    public function restaurants(Request $request)
    {
        return view('website.restaurants', [
            'restaurants' => DummyData::restaurants(),
            'cuisines' => DummyData::cuisines(),
            'cities' => array_values(array_unique(array_column(DummyData::restaurants(), 'city'))),
            'filters' => $request->only(['location', 'date', 'time', 'guests']),
        ]);
    }

    public function restaurant(int $id)
    {
        abort_unless($restaurant = DummyData::restaurant($id), 404);
        $meals = collect(DummyData::meals($id))->groupBy('category');

        return view('website.restaurant-show', compact('restaurant', 'meals'));
    }

    public function reservation(Request $request, ?int $restaurant = null)
    {
        $restaurants = [];
        foreach (DummyData::restaurants() as $r) {
            if ($r['status'] !== 'active') {
                continue;
            }
            $restaurants[] = $r + ['tables' => DummyData::tables($r['id']), 'meals' => array_values(array_filter(DummyData::meals($r['id']), fn ($m) => $m['available']))];
        }

        return view('website.reservation', [
            'restaurants' => $restaurants,
            'selected' => $restaurant,
            'prefill' => $request->only(['date', 'time', 'guests']),
            'slots' => DummyData::timeSlots(),
        ]);
    }

    public function myReservations()
    {
        return view('website.my-reservations', ['reservations' => DummyData::myReservations()]);
    }

    public function login()
    {
        return view('auth.login');
    }

    public function register()
    {
        return view('auth.register');
    }
}
