<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use App\Models\Reservation;
use App\Models\Restaurant;
use App\Models\Table;
use App\Support\DummyData;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    // Affiche la page de réservation (GET /reservation/{restaurant?})
    public function create(Request $request, ?int $restaurant = null)
    {
        // après une erreur, on garde le restaurant déjà choisi
        $selected = $restaurant ?? old('restaurant_id');

        $restaurants = Restaurant::where('status', 'active')
            ->with(['tables', 'meals.category'])
            ->get();

        // On prépare les mêmes tableaux que DummyData pour que reservation.js ne change pas
        $data = $restaurants->map(fn ($r) => [
            'id' => $r->id,
            'name' => $r->name,
            'location' => $r->location,
            'tables' => $r->tables->map(fn ($t) => [
                'id' => $t->id,
                'name' => $t->name,
                'capacity' => $t->capacity,
                'zone' => $t->zone,
                'available' => (bool) $t->is_available,
            ])->all(),
            'meals' => $r->meals->where('is_available', true)->map(fn ($m) => [
                'id' => $m->id,
                'name' => $m->name,
                'description' => $m->description,
                'price' => (float) $m->price,
                'image' => $m->imageUrl(),
                'category' => $m->category->name,
            ])->values()->all(),
        ])->all();

        // Les tables déjà prises (réservations en attente ou confirmées, d'aujourd'hui et après)
        $booked = Reservation::whereIn('status', ['pending', 'confirmed'])
            ->where('date', '>=', date('Y-m-d'))
            ->get(['table_id', 'date', 'time'])
            ->toArray();

        return view('website.reservation', [
            'restaurants' => $data,
            'booked' => $booked,
            'selected' => $selected ? (int) $selected : null,
            'prefill' => $request->only(['date', 'time', 'guests']),
            'slots' => DummyData::timeSlots(),
        ]);
    }

    // Liste des réservations de l'utilisateur connecté (GET /my-reservations)
    public function index()
    {
        $reservations = Reservation::where('user_id', auth()->id())
            ->with(['restaurant', 'table', 'items.meal'])
            ->orderBy('date')
            ->orderBy('time')
            ->get();

        $today = date('Y-m-d');

        // à venir : aujourd'hui ou après, et encore active
        $isUpcoming = fn ($r) => $r->date >= $today && in_array($r->status, ['pending', 'confirmed']);

        $upcoming = $reservations->filter($isUpcoming);

        // passées : le reste, de la plus récente à la plus ancienne
        $past = $reservations->reject($isUpcoming)->reverse();

        return view('website.my-reservations', compact('upcoming', 'past'));
    }
    

    // Enregistre la réservation (POST /reservation)
    public function store(Request $request)
    {
        $request->validate([
            'restaurant_id' => 'required|exists:restaurants,id',
            'table_id' => 'required|exists:tables,id',
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required|date_format:H:i',
            'guests' => 'required|integer|min:1|max:20',
            'notes' => 'nullable|string|max:500',
            'meals' => 'nullable|array',
        ]);

        $table = Table::find($request->table_id);

        // La table doit appartenir au restaurant choisi et être disponible
        if ($table->restaurant_id != $request->restaurant_id || !$table->is_available) {
            return back()->withErrors(['table_id' => 'Cette table n\'est pas disponible.'])->withInput();
        }

        // La table doit avoir assez de places
        if ($table->capacity < $request->guests) {
            return back()->withErrors(['table_id' => 'Cette table est trop petite pour ' . $request->guests . ' personnes.'])->withInput();
        }

        // La table ne doit pas déjà être réservée à la même date et la même heure
        $dejaPrise = Reservation::where('table_id', $table->id)
            ->where('date', $request->date)
            ->where('time', $request->time)
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($dejaPrise) {
            return back()->withErrors(['table_id' => 'Cette table est déjà réservée à cette heure.'])->withInput();
        }

        $reservation = Reservation::create([
            'user_id' => auth()->id(),
            'restaurant_id' => $request->restaurant_id,
            'table_id' => $table->id,
            'date' => $request->date,
            'time' => $request->time,
            'guests' => $request->guests,
            'notes' => $request->notes,
        ]);

        // Le code a besoin de l'id, donc on le met après la création
        $reservation->update([
            'code' => 'RSV-' . str_pad($reservation->id + 1000, 5, '0', STR_PAD_LEFT),
        ]);

        // Les plats : le prix vient de la base de données, jamais du formulaire
        foreach ($request->meals ?? [] as $mealId => $quantity) {
            if ($quantity < 1) {
                continue;
            }

            $meal = Meal::where('restaurant_id', $request->restaurant_id)
                ->where('is_available', true)
                ->find($mealId);

            if ($meal) {
                $reservation->items()->create([
                    'meal_id' => $meal->id,
                    'quantity' => $quantity,
                    'unit_price' => $meal->price,
                ]);
            }
        }

        return to_route('website.reservations')->with('success', 'Réservation ' . $reservation->code . ' enregistrée.');
    }

    // Annule une réservation (PATCH /my-reservations/{reservation}/cancel)
    public function cancel(Reservation $reservation)
    {
        // on n'annule que ses propres réservations
        abort_unless($reservation->user_id === auth()->id(), 403);

        if (!in_array($reservation->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'Cette réservation ne peut plus être annulée.');
        }

        // la page promet : annulation gratuite jusqu'à 2 heures avant
        if (strtotime($reservation->date . ' ' . $reservation->time) - time() < 7200) {
            return back()->with('error', 'Annulation impossible moins de 2 heures avant la réservation.');
        }

        $reservation->update(['status' => 'cancelled']);

        return back()->with('success', 'Réservation ' . $reservation->code . ' annulée.');
    }
}