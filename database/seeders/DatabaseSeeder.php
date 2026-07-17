<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@sellkero.com',
            'phone' => '0300-0000000',
            'is_verified' => true,
        ]);

        // Run seeders in order
        $this->call([
            CategorySeeder::class,
            LocationSeeder::class,
            MobileBrandSeeder::class,
            ListingSeeder::class,
        ]);
    }
}
