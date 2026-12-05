<?php

namespace App\Support;

/**
 * Données factices pour la démonstration du frontend.
 * À remplacer plus tard par des modèles Eloquent (Restaurant, Table, Meal, Reservation, User).
 * Les clés de chaque tableau correspondent aux futures colonnes MySQL.
 */
class DummyData
{
    public const CURRENCY = 'TND';

    public static function img(string $id, int $w = 800): string
    {
        return "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w={$w}&q=80";
    }

    public static function restaurants(): array
    {
        $hoursA = [['Mon – Fri', '12:00 – 23:00'], ['Sat – Sun', '11:00 – 00:00']];
        $hoursB = [['Mon – Thu', '12:00 – 22:30'], ['Fri – Sun', '12:00 – 00:00']];

        return [
            1 => ['id' => 1, 'name' => 'Le Jasmin', 'city' => 'Tunis', 'location' => 'La Marsa, Tunis', 'address' => '12 Avenue Habib Bourguiba, La Marsa', 'cuisine' => 'Mediterranean', 'rating' => 4.8, 'reviews' => 326, 'price_range' => '$$$', 'status' => 'active',
                'image' => self::img('1517248135467-4c7edcad34c4'), 'gallery' => [self::img('1555396273-367ea4eb4db5'), self::img('1414235077428-338989a2e8c0'), self::img('1552566626-52f8b828add9')],
                'description' => 'A sun-drenched terrace overlooking the Gulf of Tunis. Le Jasmin serves refined Mediterranean cuisine built on fresh seafood, olive oil and herbs from local farms.',
                'phone' => '+216 71 000 111', 'email' => 'contact@lejasmin.tn', 'hours' => $hoursA],
            2 => ['id' => 2, 'name' => 'Dar El Zitouna', 'city' => 'Sfax', 'location' => 'Medina, Sfax', 'address' => '5 Rue de la Kasbah, Medina de Sfax', 'cuisine' => 'Tunisian', 'rating' => 4.7, 'reviews' => 214, 'price_range' => '$$',  'status' => 'active',
                'image' => self::img('1559339352-11d035aa65de'), 'gallery' => [self::img('1466978913421-dad2ebd01d17'), self::img('1414235077428-338989a2e8c0'), self::img('1517248135467-4c7edcad34c4')],
                'description' => 'Authentic Tunisian cooking inside a restored traditional house. Slow-cooked tajines, handmade couscous and warm hospitality in a courtyard full of lemon trees.',
                'phone' => '+216 74 222 333', 'email' => 'hello@darelzitouna.tn', 'hours' => $hoursB],
            3 => ['id' => 3, 'name' => 'Bella Notte', 'city' => 'Sousse', 'location' => 'Port El Kantaoui, Sousse', 'address' => '27 Boulevard 14 Janvier, Port El Kantaoui', 'cuisine' => 'Italian', 'rating' => 4.6, 'reviews' => 189, 'price_range' => '$$',  'status' => 'active',
                'image' => self::img('1552566626-52f8b828add9'), 'gallery' => [self::img('1555396273-367ea4eb4db5'), self::img('1559339352-11d035aa65de'), self::img('1466978913421-dad2ebd01d17')],
                'description' => 'Wood-fired pizzas, fresh pasta made every morning and a candle-lit dining room that feels like a night in Naples.',
                'phone' => '+216 73 444 555', 'email' => 'ciao@bellanotte.tn', 'hours' => $hoursA],
            4 => ['id' => 4, 'name' => 'Sakura House', 'city' => 'Tunis', 'location' => 'Lac 2, Tunis', 'address' => 'Rue du Lac Windermere, Les Berges du Lac 2', 'cuisine' => 'Japanese', 'rating' => 4.5, 'reviews' => 142, 'price_range' => '$$$', 'status' => 'active',
                'image' => self::img('1466978913421-dad2ebd01d17'), 'gallery' => [self::img('1552566626-52f8b828add9'), self::img('1517248135467-4c7edcad34c4'), self::img('1414235077428-338989a2e8c0')],
                'description' => 'Minimalist Japanese dining with an omakase counter, seasonal sushi and a calm, elegant atmosphere.',
                'phone' => '+216 71 666 777', 'email' => 'info@sakurahouse.tn', 'hours' => $hoursB],
            5 => ['id' => 5, 'name' => 'The Grill Society', 'city' => 'Hammamet', 'location' => 'Yasmine, Hammamet', 'address' => '3 Avenue des Nations Unies, Yasmine Hammamet', 'cuisine' => 'Steakhouse', 'rating' => 4.4, 'reviews' => 97, 'price_range' => '$$$', 'status' => 'active',
                'image' => self::img('1414235077428-338989a2e8c0'), 'gallery' => [self::img('1559339352-11d035aa65de'), self::img('1555396273-367ea4eb4db5'), self::img('1466978913421-dad2ebd01d17')],
                'description' => 'Premium aged cuts grilled over charcoal, classic sides and an award-winning wine list.',
                'phone' => '+216 72 888 999', 'email' => 'book@grillsociety.tn', 'hours' => $hoursA],
            6 => ['id' => 6, 'name' => 'Café Maison', 'city' => 'Djerba', 'location' => 'Houmt Souk, Djerba', 'address' => '18 Rue Taieb Mehiri, Houmt Souk', 'cuisine' => 'French Bistro', 'rating' => 4.3, 'reviews' => 76, 'price_range' => '$$',  'status' => 'inactive',
                'image' => self::img('1555396273-367ea4eb4db5'), 'gallery' => [self::img('1517248135467-4c7edcad34c4'), self::img('1552566626-52f8b828add9'), self::img('1559339352-11d035aa65de')],
                'description' => 'A cosy French bistro for long lunches: croque-monsieur, onion soup, fresh pastries and great coffee.',
                'phone' => '+216 75 123 456', 'email' => 'bonjour@cafemaison.tn', 'hours' => $hoursB],
        ];
    }

    public static function restaurant(int $id): ?array
    {
        return self::restaurants()[$id] ?? null;
    }

    public static function cuisines(): array
    {
        return array_values(array_unique(array_column(self::restaurants(), 'cuisine')));
    }

    public static function categories(): array
    {
        return ['Starters', 'Main Courses', 'Desserts', 'Drinks'];
    }

    public static function meals(?int $restaurantId = null): array
    {
        $i = fn ($id) => self::img($id, 600);
        $rows = [
            // restaurant, category, name, description, price, image, popular, available
            [1, 'Starters', 'Burrata & Roasted Tomatoes', 'Creamy burrata, slow-roasted tomatoes, basil oil.', 14.5, $i('1540189549336-e6e99c3679fe'), 0, 1],
            [1, 'Main Courses', 'Grilled Sea Bream', 'Whole sea bream, lemon butter, grilled vegetables.', 38.0, $i('1519708227418-c8fd9a32b7a2'), 1, 1],
            [1, 'Main Courses', 'Seafood Linguine', 'Fresh linguine, shrimp, mussels and garlic.', 32.0, $i('1473093295043-cdd812d0e601'), 1, 1],
            [1, 'Desserts', 'Chocolate Fondant', 'Warm chocolate heart, vanilla ice cream.', 12.0, $i('1565958011703-44f9829ba187'), 0, 1],
            [1, 'Drinks', 'Fresh Mint Lemonade', 'Pressed lemons, mint and a touch of honey.', 6.0, $i('1546069901-ba9599a7e63c'), 0, 1],
            [2, 'Starters', 'Brik à l’Oeuf', 'Crispy pastry, egg, tuna and capers.', 7.5, $i('1482049016688-2d3e1b311543'), 0, 1],
            [2, 'Main Courses', 'Couscous with Lamb', 'Hand-rolled semolina, tender lamb and vegetables.', 28.0, $i('1504674900247-0877df9cc836'), 1, 1],
            [2, 'Main Courses', 'Lablabi Royal', 'Chickpea soup, harissa, olive oil, egg.', 16.0, $i('1476224203421-9ac39bcb3327'), 0, 1],
            [2, 'Desserts', 'Makroud & Mint Tea', 'Date-filled semolina pastry, honey syrup.', 8.0, $i('1565958011703-44f9829ba187'), 0, 1],
            [2, 'Drinks', 'Mint Tea with Pine Nuts', 'Traditional Tunisian tea.', 5.0, $i('1546069901-ba9599a7e63c'), 0, 1],
            [3, 'Starters', 'Caprese Salad', 'Mozzarella, tomatoes, basil, balsamic.', 12.0, $i('1540189549336-e6e99c3679fe'), 0, 1],
            [3, 'Main Courses', 'Margherita Pizza', 'San Marzano tomato, mozzarella, fresh basil.', 18.0, $i('1513104890138-7c749659a591'), 1, 1],
            [3, 'Main Courses', 'Tagliatelle Carbonara', 'Guanciale, egg yolk, pecorino.', 22.0, $i('1563379926898-05f4575a45d8'), 1, 1],
            [3, 'Desserts', 'Tiramisu', 'Mascarpone cream, espresso, cocoa.', 10.0, $i('1565958011703-44f9829ba187'), 0, 1],
            [4, 'Starters', 'Edamame & Sea Salt', 'Steamed young soybeans.', 7.0, $i('1546069901-ba9599a7e63c'), 0, 1],
            [4, 'Main Courses', 'Salmon Nigiri Set', 'Eight pieces of fresh salmon nigiri.', 34.0, $i('1519708227418-c8fd9a32b7a2'), 1, 1],
            [4, 'Main Courses', 'Chicken Katsu Curry', 'Crispy chicken cutlet, Japanese curry, rice.', 26.0, $i('1476224203421-9ac39bcb3327'), 0, 0],
            [4, 'Drinks', 'Matcha Latte', 'Ceremonial grade matcha, steamed milk.', 8.0, $i('1546069901-ba9599a7e63c'), 0, 1],
            [5, 'Starters', 'Caesar Salad', 'Romaine, parmesan, croutons, anchovy dressing.', 13.0, $i('1540189549336-e6e99c3679fe'), 0, 1],
            [5, 'Main Courses', 'Ribeye Steak 300g', 'Charcoal-grilled, herb butter, fries.', 55.0, $i('1504674900247-0877df9cc836'), 1, 1],
            [5, 'Main Courses', 'Smash Burger', 'Double beef patty, cheddar, house sauce.', 24.0, $i('1551782450-a2132b4ba21d'), 1, 1],
            [5, 'Desserts', 'New York Cheesecake', 'Creamy cheesecake, berry compote.', 11.0, $i('1565958011703-44f9829ba187'), 0, 1],
            [6, 'Starters', 'French Onion Soup', 'Gratinated with Gruyère.', 12.0, $i('1476224203421-9ac39bcb3327'), 0, 1],
            [6, 'Main Courses', 'Croque Madame', 'Ham, béchamel, cheese, fried egg.', 17.0, $i('1482049016688-2d3e1b311543'), 0, 1],
            [6, 'Desserts', 'Crêpes Suzette', 'Orange butter sauce, flambéed.', 11.0, $i('1567620905732-2d1ec7ab7445'), 1, 1],
        ];

        $meals = [];
        foreach ($rows as $n => [$r, $cat, $name, $desc, $price, $image, $popular, $available]) {
            $meals[] = ['id' => $n + 1, 'restaurant_id' => $r, 'category' => $cat, 'name' => $name, 'description' => $desc,
                'price' => $price, 'image' => $image, 'popular' => (bool) $popular, 'available' => (bool) $available];
        }

        return $restaurantId ? array_values(array_filter($meals, fn ($m) => $m['restaurant_id'] === $restaurantId)) : $meals;
    }

    public static function popularMeals(int $limit = 8): array
    {
        $meals = array_filter(self::meals(), fn ($m) => $m['popular'] && $m['available']);
        $restaurants = self::restaurants();
        $meals = array_map(fn ($m) => $m + ['restaurant' => $restaurants[$m['restaurant_id']]['name']], $meals);

        return array_slice(array_values($meals), 0, $limit);
    }

    public static function tables(?int $restaurantId = null): array
    {
        $tables = [];
        $id = 1;
        foreach (self::restaurants() as $r) {
            foreach ([['T1', 2, 'Indoor'], ['T2', 2, 'Window'], ['T3', 4, 'Indoor'], ['T4', 4, 'Terrace'], ['T5', 6, 'Terrace'], ['T6', 8, 'Private room']] as $k => [$name, $cap, $zone]) {
                $tables[] = ['id' => $id++, 'restaurant_id' => $r['id'], 'name' => $name, 'capacity' => $cap, 'zone' => $zone,
                    'available' => ! (($r['id'] + $k) % 5 === 0)];
            }
        }

        return $restaurantId ? array_values(array_filter($tables, fn ($t) => $t['restaurant_id'] === $restaurantId)) : $tables;
    }

    public static function customers(): array
    {
        $names = ['Amira Ben Salah', 'Yassine Trabelsi', 'Sarra Mejri', 'Karim Jlassi', 'Nour Chaabane', 'Mohamed Gharbi', 'Ines Hammami', 'Walid Bouzid'];
        $out = [];
        foreach ($names as $k => $n) {
            $out[$k + 1] = ['id' => $k + 1, 'name' => $n, 'email' => strtolower(str_replace(' ', '.', $n)).'@example.com',
                'phone' => '+216 9'.rand(0, 9).' '.rand(100, 999).' '.rand(100, 999), 'joined' => date('Y-m-d', strtotime('-'.(($k + 1) * 23).' days')),
                'active' => $k !== 3 && $k !== 6, 'avatar' => 'https://i.pravatar.cc/120?img='.(10 + $k * 3)];
        }

        return $out;
    }

    public static function reservations(): array
    {
        $statuses = ['pending', 'confirmed', 'confirmed', 'cancelled', 'pending', 'confirmed', 'rejected', 'confirmed'];
        $restaurants = self::restaurants();
        $customers = self::customers();
        $out = [];
        for ($i = 1; $i <= 24; $i++) {
            $rid = (($i * 2) % 6) + 1;
            $cid = (($i * 3) % 8) + 1;
            $meals = array_slice(self::meals($rid), 0, 2);
            $tables = self::tables($rid);
            $table = $tables[$i % 6];
            $offset = $i - 8; // du passé au futur
            $out[] = [
                'id' => $i, 'code' => 'RSV-'.str_pad((string) (1000 + $i), 5, '0', STR_PAD_LEFT),
                'customer_id' => $cid, 'customer' => $customers[$cid], 'restaurant_id' => $rid, 'restaurant' => $restaurants[$rid],
                'date' => date('Y-m-d', strtotime(($offset >= 0 ? '+' : '').$offset.' days')),
                'time' => ['12:30', '13:00', '19:30', '20:00', '20:30', '21:00'][$i % 6],
                'guests' => [2, 4, 3, 6, 2, 5][$i % 6], 'table' => $table['name'].' ('.$table['zone'].')',
                'status' => $statuses[$i % 8],
                'meals' => array_map(fn ($m, $q) => ['name' => $m['name'], 'qty' => $q, 'price' => $m['price']], $meals, [2, 1]),
                'notes' => $i % 3 === 0 ? 'Birthday celebration, please prepare a small cake.' : '',
            ];
        }

        return $out;
    }

    /** Réservations du client connecté (démo : client n°1 et 2). */
    public static function myReservations(): array
    {
        return array_values(array_filter(self::reservations(), fn ($r) => in_array($r['customer_id'], [1, 2, 3])));
    }

    public static function timeSlots(): array
    {
        $s = [];
        for ($h = 12; $h <= 21; $h++) {
            $s[] = sprintf('%02d:00', $h);
            $s[] = sprintf('%02d:30', $h);
        }

        return $s;
    }
}
