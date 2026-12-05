<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Restaurant;
use App\Models\Table;
class TableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        $tables = [
            ['T1', 2, 'Indoor'],
            ['T2', 2, 'Window'],
            ['T3', 4, 'Indoor'],
            ['T4', 4, 'Terrace'],
            ['T5', 6, 'Terrace'],
            ['T6', 8, 'Private room'],
        ];

        foreach (Restaurant::all() as $restaurant) {
            foreach ($tables as $k => [$name, $capacity, $zone]) {
                Table::create([
                    'restaurant_id' => $restaurant->id,
                    'name' => $name,
                    'capacity' => $capacity,
                    'zone' => $zone,
                    // quelques tables indisponibles, comme dans les données factices
                    'is_available' => ($restaurant->id + $k) % 5 !== 0,
                ]);
            }
        }
    }
}
