<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Administrateur (mot de passe : password, haché automatiquement par le modèle User)
        User::create([
            'name' => 'Admin Savora',
            'email' => 'admin@savora.test',
            'password' => 'password',
            'role' => 'admin',
            'phone' => '+216 71 000 000',
            'is_active' => true,
        ]);

        $names = [
            'Amira Ben Salah', 'Yassine Trabelsi', 'Sarra Mejri', 'Karim Jlassi',
            'Nour Chaabane', 'Mohamed Gharbi', 'Ines Hammami', 'Walid Bouzid',
        ];

        foreach ($names as $k => $name) {
            User::create([
                'name' => $name,
                'email' => strtolower(str_replace(' ', '.', $name)) . '@example.com',
                'password' => 'password',
                'role' => 'customer',
                'phone' => '+216 9' . $k . ' 123 45' . $k,
                // le 4e et le 7e clients sont désactivés
                'is_active' => $k !== 3 && $k !== 6,
            ]);
        }
    }
}