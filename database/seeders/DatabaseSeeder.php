<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Sport;
use App\Models\Complex;
use App\Models\Field;
use App\Models\TimeSlot;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Comptes de test (Admin, Gérant, Client)
        User::firstOrCreate(
            ['email' => 'admin@matchup.test'],
            [
                'name' => 'Administrateur MatchUp',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        $manager = User::firstOrCreate(
            ['email' => 'manager@matchup.test'],
            [
                'name' => 'Gérant Complexes',
                'password' => Hash::make('password123'),
                'role' => 'manager',
            ]
        );

        User::firstOrCreate(
            ['email' => 'client@matchup.test'],
            [
                'name' => 'Joueur Client',
                'password' => Hash::make('password123'),
                'role' => 'client',
            ]
        );

        // 2. Sports
        $football = Sport::firstOrCreate(['name' => 'Football']);
        $padel = Sport::firstOrCreate(['name' => 'Padel']);
        $tennis = Sport::firstOrCreate(['name' => 'Tennis']);

        // 3. Complexes sportifs en Tunisie (approuvés pour affichage immédiat)
        $complexesData = [
            [
                'name' => 'Sfax Arena Sports Club',
                'city' => 'Sfax',
                'address' => 'Route de Tunis Km 4',
                'phone' => '+216 74 220 110',
                'description' => 'Complexe moderne équipé de terrains synthétiques dernière génération et éclairage LED.',
                'fields' => [
                    [
                        'name' => 'Terrain Foot 5 - A',
                        'sport_id' => $football->id,
                        'surface_type' => 'Gazon synthétique',
                        'is_indoor' => false,
                        'rate' => 80.00,
                    ],
                    [
                        'name' => 'Court Padel Pro 1',
                        'sport_id' => $padel->id,
                        'surface_type' => 'Moquette sablée',
                        'is_indoor' => true,
                        'rate' => 60.00,
                    ],
                ],
            ],
            [
                'name' => 'Carthage Padel & Foot Center',
                'city' => 'Tunis',
                'address' => 'Les Berges du Lac 2',
                'phone' => '+216 71 960 450',
                'description' => 'Espace sportif premium au cœur du Lac 2 avec vestiaires VIP et cafétéria.',
                'fields' => [
                    [
                        'name' => 'Arena Foot 7',
                        'sport_id' => $football->id,
                        'surface_type' => 'Gazon synthétique FIFA Pro',
                        'is_indoor' => false,
                        'rate' => 120.00,
                    ],
                    [
                        'name' => 'Padel Panoramic 1',
                        'sport_id' => $padel->id,
                        'surface_type' => 'Gazon texturé',
                        'is_indoor' => true,
                        'rate' => 70.00,
                    ],
                    [
                        'name' => 'Court Tennis Terre Battue',
                        'sport_id' => $tennis->id,
                        'surface_type' => 'Terre battue',
                        'is_indoor' => false,
                        'rate' => 50.00,
                    ],
                ],
            ],
            [
                'name' => 'Sahel Sport Village',
                'city' => 'Sousse',
                'address' => 'Boulevard 14 Janvier, Kantaoui',
                'phone' => '+216 73 348 900',
                'description' => 'Complexe multi-sports en plein air proche de la zone touristique.',
                'fields' => [
                    [
                        'name' => 'Terrain Synthétique Sud',
                        'sport_id' => $football->id,
                        'surface_type' => 'Gazon synthétique',
                        'is_indoor' => false,
                        'rate' => 90.00,
                    ],
                    [
                        'name' => 'Court Tennis Central',
                        'sport_id' => $tennis->id,
                        'surface_type' => 'Dur (Résine)',
                        'is_indoor' => false,
                        'rate' => 45.00,
                    ],
                ],
            ],
            [
                'name' => 'Tataouine Oasis Stadium',
                'city' => 'Tataouine',
                'address' => 'Avenue Habib Bourguiba',
                'phone' => '+216 75 860 320',
                'description' => 'Terrains éclairés ouverts jusqu’à minuit pour tournois et matchs amicaux.',
                'fields' => [
                    [
                        'name' => 'Terrain Oasis 1',
                        'sport_id' => $football->id,
                        'surface_type' => 'Gazon synthétique',
                        'is_indoor' => false,
                        'rate' => 65.00,
                    ],
                    [
                        'name' => 'Padel Sud 1',
                        'sport_id' => $padel->id,
                        'surface_type' => 'Moquette sablée',
                        'is_indoor' => false,
                        'rate' => 50.00,
                    ],
                ],
            ],
        ];

        // 4. Horaires types (générés pour les 7 jours de la semaine : 0 = Dimanche à 6 = Samedi)
        $timeRanges = [
            ['start_time' => '16:00:00', 'end_time' => '17:30:00'],
            ['start_time' => '17:30:00', 'end_time' => '19:00:00'],
            ['start_time' => '19:00:00', 'end_time' => '20:30:00'],
            ['start_time' => '20:30:00', 'end_time' => '22:00:00'],
        ];

        foreach ($complexesData as $data) {
            $complex = Complex::create([
                'manager_id' => $manager->id,
                'name' => $data['name'],
                'city' => $data['city'],
                'address' => $data['address'],
                'phone' => $data['phone'],
                'description' => $data['description'],
                'is_approved' => true,
            ]);

            foreach ($data['fields'] as $fieldData) {
                $field = Field::create([
                    'complex_id' => $complex->id,
                    'sport_id' => $fieldData['sport_id'],
                    'name' => $fieldData['name'],
                    'surface_type' => $fieldData['surface_type'],
                    'is_indoor' => $fieldData['is_indoor'],
                    'is_active' => true,
                    'default_hourly_rate' => $fieldData['rate'],
                ]);

                for ($day = 0; $day <= 6; $day++) {
                    foreach ($timeRanges as $range) {
                        TimeSlot::create([
                            'field_id' => $field->id,
                            'day_of_week' => $day,
                            'start_time' => $range['start_time'],
                            'end_time' => $range['end_time'],
                            'price' => $fieldData['rate'],
                        ]);
                    }
                }
            }
        }
    }
}