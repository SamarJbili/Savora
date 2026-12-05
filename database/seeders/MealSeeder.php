<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Meal;
class MealSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $img = fn ($id) => "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w=600&q=80";

        // restaurant_id, catégorie, nom, description, prix, image, populaire, disponible
        $meals = [
            [1, 'Starters', 'Burrata & Roasted Tomatoes', 'Creamy burrata, slow-roasted tomatoes, basil oil.', 14.5, '1540189549336-e6e99c3679fe', false, true],
            [1, 'Main Courses', 'Grilled Sea Bream', 'Whole sea bream, lemon butter, grilled vegetables.', 38.0, '1519708227418-c8fd9a32b7a2', true, true],
            [1, 'Main Courses', 'Seafood Linguine', 'Fresh linguine, shrimp, mussels and garlic.', 32.0, '1473093295043-cdd812d0e601', true, true],
            [1, 'Desserts', 'Chocolate Fondant', 'Warm chocolate heart, vanilla ice cream.', 12.0, '1565958011703-44f9829ba187', false, true],
            [1, 'Drinks', 'Fresh Mint Lemonade', 'Pressed lemons, mint and a touch of honey.', 6.0, '1546069901-ba9599a7e63c', false, true],
            [2, 'Starters', 'Brik à l’Oeuf', 'Crispy pastry, egg, tuna and capers.', 7.5, '1482049016688-2d3e1b311543', false, true],
            [2, 'Main Courses', 'Couscous with Lamb', 'Hand-rolled semolina, tender lamb and vegetables.', 28.0, '1504674900247-0877df9cc836', true, true],
            [2, 'Main Courses', 'Lablabi Royal', 'Chickpea soup, harissa, olive oil, egg.', 16.0, '1476224203421-9ac39bcb3327', false, true],
            [2, 'Desserts', 'Makroud & Mint Tea', 'Date-filled semolina pastry, honey syrup.', 8.0, '1565958011703-44f9829ba187', false, true],
            [2, 'Drinks', 'Mint Tea with Pine Nuts', 'Traditional Tunisian tea.', 5.0, '1546069901-ba9599a7e63c', false, true],
            [3, 'Starters', 'Caprese Salad', 'Mozzarella, tomatoes, basil, balsamic.', 12.0, '1540189549336-e6e99c3679fe', false, true],
            [3, 'Main Courses', 'Margherita Pizza', 'San Marzano tomato, mozzarella, fresh basil.', 18.0, '1513104890138-7c749659a591', true, true],
            [3, 'Main Courses', 'Tagliatelle Carbonara', 'Guanciale, egg yolk, pecorino.', 22.0, '1563379926898-05f4575a45d8', true, true],
            [3, 'Desserts', 'Tiramisu', 'Mascarpone cream, espresso, cocoa.', 10.0, '1565958011703-44f9829ba187', false, true],
            [4, 'Starters', 'Edamame & Sea Salt', 'Steamed young soybeans.', 7.0, '1546069901-ba9599a7e63c', false, true],
            [4, 'Main Courses', 'Salmon Nigiri Set', 'Eight pieces of fresh salmon nigiri.', 34.0, '1519708227418-c8fd9a32b7a2', true, true],
            [4, 'Main Courses', 'Chicken Katsu Curry', 'Crispy chicken cutlet, Japanese curry, rice.', 26.0, '1476224203421-9ac39bcb3327', false, false],
            [4, 'Drinks', 'Matcha Latte', 'Ceremonial grade matcha, steamed milk.', 8.0, '1546069901-ba9599a7e63c', false, true],
            [5, 'Starters', 'Caesar Salad', 'Romaine, parmesan, croutons, anchovy dressing.', 13.0, '1540189549336-e6e99c3679fe', false, true],
            [5, 'Main Courses', 'Ribeye Steak 300g', 'Charcoal-grilled, herb butter, fries.', 55.0, '1504674900247-0877df9cc836', true, true],
            [5, 'Main Courses', 'Smash Burger', 'Double beef patty, cheddar, house sauce.', 24.0, '1551782450-a2132b4ba21d', true, true],
            [5, 'Desserts', 'New York Cheesecake', 'Creamy cheesecake, berry compote.', 11.0, '1565958011703-44f9829ba187', false, true],
            [6, 'Starters', 'French Onion Soup', 'Gratinated with Gruyère.', 12.0, '1476224203421-9ac39bcb3327', false, true],
            [6, 'Main Courses', 'Croque Madame', 'Ham, béchamel, cheese, fried egg.', 17.0, '1482049016688-2d3e1b311543', false, true],
            [6, 'Desserts', 'Crêpes Suzette', 'Orange butter sauce, flambéed.', 11.0, '1567620905732-2d1ec7ab7445', true, true],
        ];

        foreach ($meals as [$restaurantId, $category, $name, $description, $price, $image, $popular, $available]) {
            Meal::create([
                'restaurant_id' => $restaurantId,
                'category_id' => Category::where('name', $category)->first()->id,
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'image' => $img($image),
                'is_popular' => $popular,
                'is_available' => $available,
            ]);
        }
    
    }
}
