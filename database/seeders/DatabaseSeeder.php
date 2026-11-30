<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Sport;
use App\Models\Complex;
use App\Models\Field;
use App\Models\TimeSlot;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Création des utilisateurs avec rôles distincts
        $admin = User::create([
            'name' => 'Admin MatchUp',
            'email' => 'admin@matchup.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '20111222',
            'is_active' => true,
        ]);

        $manager = User::create([
            'name' => 'Gérant Club Padel',
            'email' => 'manager@matchup.test',
            'password' => Hash::make('password123'),
            'role' => 'manager',
            'phone' => '20333444',
            'is_active' => true,
        ]);

        $client = User::create([
            'name' => 'Mohamed Joueur',
            'email' => 'client@matchup.test',
            'password' => Hash::make('password123'),
            'role' => 'client',
            'phone' => '20555666',
            'is_active' => true,
        ]);

        // 2. Création des Sports
        $padel = Sport::create(['name' => 'Padel', 'icon' => 'padel.svg']);
        $foot = Sport::create(['name' => 'Football à 5', 'icon' => 'football.svg']);
        $tennis = Sport::create(['name' => 'Tennis', 'icon' => 'tennis.svg']);

        // 3. Création d'un Complexe pour le gérant
        $complex = Complex::create([
            'manager_id' => $manager->id,
            'name' => 'Sfax Arena Sports Club',
            'address' => 'Route de Soukra Km 3',
            'city' => 'Sfax',
            'phone' => '74123456',
            'description' => 'Complexe sportif haut de gamme avec terrains couverts de padel et gazon synthétique.',
            'is_approved' => true,
        ]);

        // 4. Création de deux terrains
        $field1 = Field::create([
            'complex_id' => $complex->id,
            'sport_id' => $padel->id,
            'name' => 'Court Padel Panoramique 1',
            'surface_type' => 'Gazon synthétique sablé',
            'is_indoor' => true,
            'is_active' => true,
            'default_hourly_rate' => 60.00,
        ]);

        $field2 = Field::create([
            'complex_id' => $complex->id,
            'sport_id' => $foot->id,
            'name' => 'Terrain Foot 5 Outdoor',
            'surface_type' => 'Gazon synthétique dernière génération',
            'is_indoor' => false,
            'is_active' => true,
            'default_hourly_rate' => 80.00,
        ]);

        // 5. Création de créneaux horaires types (ex: du Lundi au Dimanche)
        $slots = [
            ['16:00:00', '17:30:00', 60.00],
            ['17:30:00', '19:00:00', 70.00],
            ['19:00:00', '20:30:00', 80.00],
            ['20:30:00', '22:00:00', 80.00],
        ];

        for ($day = 1; $day <= 7; $day++) {
            foreach ($slots as $slot) {
                TimeSlot::create([
                    'field_id' => $field1->id,
                    'day_of_week' => $day,
                    'start_time' => $slot[0],
                    'end_time' => $slot[1],
                    'price' => $slot[2],
                ]);
            }
        }
    }
}