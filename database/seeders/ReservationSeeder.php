<?php

namespace Database\Seeders;

use App\Models\Reservation;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReservationSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = ['pending', 'confirmed', 'confirmed', 'cancelled', 'pending', 'confirmed', 'rejected', 'confirmed'];
        $times = ['12:30', '13:00', '19:30', '20:00', '20:30', '21:00'];
        $guestsList = [2, 4, 3, 6, 2, 5];
        $customers = User::where('role', 'customer')->get();

        for ($i = 1; $i <= 24; $i++) {
            $restaurant = Restaurant::find((($i * 2) % 6) + 1);
            $customer = $customers[($i * 3) % 8];
            $guests = $guestsList[$i % 6];

            // une table de ce restaurant assez grande pour les convives
            $table = $restaurant->tables()->where('capacity', '>=', $guests)->first();

            $reservation = Reservation::create([
                'user_id' => $customer->id,
                'restaurant_id' => $restaurant->id,
                'table_id' => $table->id,
                'date' => date('Y-m-d', strtotime(($i - 8) . ' days')), // du passé au futur
                'time' => $times[$i % 6],
                'guests' => $guests,
                'status' => $statuses[$i % 8],
                'notes' => $i % 3 === 0 ? 'Birthday celebration, please prepare a small cake.' : null,
            ]);

            // le code dépend de l'id, donc il est ajouté après la création
            $reservation->update([
                'code' => 'RSV-' . str_pad($reservation->id + 1000, 5, '0', STR_PAD_LEFT),
            ]);

            foreach ($restaurant->meals()->take(2)->get() as $k => $meal) {
                $reservation->items()->create([
                    'meal_id' => $meal->id,
                    'quantity' => $k === 0 ? 2 : 1,
                    'unit_price' => $meal->price,
                ]);
            }
        }
    }
}