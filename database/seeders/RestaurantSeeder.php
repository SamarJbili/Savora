<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Restaurant;
class RestaurantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        
        $img = fn ($id) => "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w=800&q=80";

        $hoursA = $this->hours(5, ['12:00', '23:00'], ['11:00', '00:00']);
        $hoursB = $this->hours(4, ['12:00', '22:30'], ['12:00', '00:00']);

        $restaurants = [
            [
                'name' => 'Le Jasmin', 'city' => 'Tunis', 'location' => 'La Marsa, Tunis',
                'address' => '12 Avenue Habib Bourguiba, La Marsa', 'cuisine' => 'Mediterranean',
                'price_range' => '$$$', 'status' => 'active', 'rating' => 4.8, 'reviews_count' => 326,
                'image' => $img('1517248135467-4c7edcad34c4'),
                'description' => 'A sun-drenched terrace overlooking the Gulf of Tunis. Le Jasmin serves refined Mediterranean cuisine built on fresh seafood, olive oil and herbs from local farms.',
                'phone' => '+216 71 000 111', 'email' => 'contact@lejasmin.tn', 'hours' => $hoursA,
            ],
            [
                'name' => 'Dar El Zitouna', 'city' => 'Sfax', 'location' => 'Medina, Sfax',
                'address' => '5 Rue de la Kasbah, Medina de Sfax', 'cuisine' => 'Tunisian',
                'price_range' => '$$', 'status' => 'active', 'rating' => 4.7, 'reviews_count' => 214,
                'image' => $img('1559339352-11d035aa65de'),
                'description' => 'Authentic Tunisian cooking inside a restored traditional house. Slow-cooked tajines, handmade couscous and warm hospitality in a courtyard full of lemon trees.',
                'phone' => '+216 74 222 333', 'email' => 'hello@darelzitouna.tn', 'hours' => $hoursB,
            ],
            [
                'name' => 'Bella Notte', 'city' => 'Sousse', 'location' => 'Port El Kantaoui, Sousse',
                'address' => '27 Boulevard 14 Janvier, Port El Kantaoui', 'cuisine' => 'Italian',
                'price_range' => '$$', 'status' => 'active', 'rating' => 4.6, 'reviews_count' => 189,
                'image' => $img('1552566626-52f8b828add9'),
                'description' => 'Wood-fired pizzas, fresh pasta made every morning and a candle-lit dining room that feels like a night in Naples.',
                'phone' => '+216 73 444 555', 'email' => 'ciao@bellanotte.tn', 'hours' => $hoursA,
            ],
            [
                'name' => 'Sakura House', 'city' => 'Tunis', 'location' => 'Lac 2, Tunis',
                'address' => 'Rue du Lac Windermere, Les Berges du Lac 2', 'cuisine' => 'Japanese',
                'price_range' => '$$$', 'status' => 'active', 'rating' => 4.5, 'reviews_count' => 142,
                'image' => $img('1466978913421-dad2ebd01d17'),
                'description' => 'Minimalist Japanese dining with an omakase counter, seasonal sushi and a calm, elegant atmosphere.',
                'phone' => '+216 71 666 777', 'email' => 'info@sakurahouse.tn', 'hours' => $hoursB,
            ],
            [
                'name' => 'The Grill Society', 'city' => 'Hammamet', 'location' => 'Yasmine, Hammamet',
                'address' => '3 Avenue des Nations Unies, Yasmine Hammamet', 'cuisine' => 'Steakhouse',
                'price_range' => '$$$', 'status' => 'active', 'rating' => 4.4, 'reviews_count' => 97,
                'image' => $img('1414235077428-338989a2e8c0'),
                'description' => 'Premium aged cuts grilled over charcoal, classic sides and an award-winning wine list.',
                'phone' => '+216 72 888 999', 'email' => 'book@grillsociety.tn', 'hours' => $hoursA,
            ],
            [
                'name' => 'Café Maison', 'city' => 'Djerba', 'location' => 'Houmt Souk, Djerba',
                'address' => '18 Rue Taieb Mehiri, Houmt Souk', 'cuisine' => 'French Bistro',
                'price_range' => '$$', 'status' => 'inactive', 'rating' => 4.3, 'reviews_count' => 76,
                'image' => $img('1555396273-367ea4eb4db5'),
                'description' => 'A cosy French bistro for long lunches: croque-monsieur, onion soup, fresh pastries and great coffee.',
                'phone' => '+216 75 123 456', 'email' => 'bonjour@cafemaison.tn', 'hours' => $hoursB,
            ],
        ];

        foreach ($restaurants as $restaurant) {
            Restaurant::create($restaurant);
        }
    }

    /** Construit les horaires des 7 jours : $weekdays jours avec $week, les autres avec $weekend. */
    private function hours(int $weekdays, array $week, array $weekend): array
    {
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $hours = [];

        foreach ($days as $i => $day) {
            [$open, $close] = $i < $weekdays ? $week : $weekend;
            $hours[$day] = ['open' => $open, 'close' => $close, 'open_day' => true];
        }

        return $hours;
    }
    
}
