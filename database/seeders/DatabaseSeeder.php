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
        // User::factory(10)->create();

        // Create admin user if not exists
        User::firstOrCreate(
            ['email' => 'admin@diccigroup.local'],
            [
                'name' => 'Admin',
                'password' => \Hash::make('password'), // Default password, should be changed
            ]
        );

        $this->call([
            NewsSeeder::class,
            ProductSeeder::class,
            SubsidiaryServiceSeeder::class,
            TeamMemberSeeder::class,
        ]);
    }
}
