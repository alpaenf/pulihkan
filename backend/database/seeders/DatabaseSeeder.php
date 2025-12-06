<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin Pulihkan',
            'email' => 'admin@pulihkan.app',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Create demo user
        User::create([
            'name' => 'Demo User',
            'email' => 'demo@pulihkan.app',
            'password' => Hash::make('demo123'),
            'role' => 'user',
            'university' => 'Universitas Indonesia',
            'major' => 'Teknik Informatika',
            'semester' => 6,
        ]);

        // Seed recommendations and affirmations
        $this->call([
            RecommendationSeeder::class,
            AffirmationSeeder::class,
        ]);
    }
}
