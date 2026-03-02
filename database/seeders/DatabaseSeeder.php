<?php

namespace Database\Seeders;

use App\Models\Emergency;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
        ]);

        $user = User::factory()->create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ]);

        // Active Emergency
        Emergency::create([
            'user_id' => $user->id,
            'status' => 'active',
            'latitude' => 37.7749,
            'longitude' => -122.4194,
            'accuracy' => 15.5,
            'description' => 'Medical emergency at downtown.',
            'is_live' => true,
        ]);

        // Responding Emergency
        Emergency::create([
            'user_id' => $user->id,
            'status' => 'responding',
            'latitude' => 34.0522,
            'longitude' => -118.2437,
            'accuracy' => 10.0,
            'description' => 'Car accident reported.',
            'is_live' => true,
        ]);

        // Resolved Emergency
        Emergency::create([
            'user_id' => $user->id,
            'status' => 'resolved',
            'latitude' => 40.7128,
            'longitude' => -74.0060,
            'accuracy' => 20.0,
            'description' => 'False alarm.',
            'is_live' => false,
        ]);
    }
}
