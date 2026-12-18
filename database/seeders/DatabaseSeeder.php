<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
{
    \App\Models\Sighting::insert([
        ['species' => 'Indian Pond Heron', 'notes' => 'Kandawgyi Lake edge', 'lat' => 16.7940, 'lng' => 96.1650, 'created_at' => now(), 'updated_at' => now()],
        ['species' => 'Common Kingfisher', 'notes' => 'Kandawgyi boardwalk', 'lat' => 16.7965, 'lng' => 96.1635, 'created_at' => now(), 'updated_at' => now()],
        ['species' => 'Rose-ringed Parakeet', 'notes' => 'Shwedagon Pagoda trees', 'lat' => 16.7984, 'lng' => 96.1497, 'created_at' => now(), 'updated_at' => now()],
        ['species' => 'Asian Koel', 'notes' => 'Downtown, near Sule Pagoda', 'lat' => 16.7745, 'lng' => 96.1580, 'created_at' => now(), 'updated_at' => now()],
        ['species' => 'Black Kite', 'notes' => 'Circling over Bogyoke Market', 'lat' => 16.7795, 'lng' => 96.1560, 'created_at' => now(), 'updated_at' => now()],
        ['species' => 'White-throated Kingfisher', 'notes' => 'Inya Lake', 'lat' => 16.8360, 'lng' => 96.1350, 'created_at' => now(), 'updated_at' => now()],
        ['species' => 'Little Egret', 'notes' => 'Hlawga Park wetland', 'lat' => 17.0360, 'lng' => 96.1120, 'created_at' => now(), 'updated_at' => now()],
        ['species' => 'Spotted Dove', 'notes' => 'Mahbandoola Park', 'lat' => 16.7820, 'lng' => 96.1630, 'created_at' => now(), 'updated_at' => now()],
    ]);
}
}
