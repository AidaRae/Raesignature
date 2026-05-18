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
        // Seed an Admin
        \App\Models\Admin::create([
            'name' => 'Super Admin',
            'email' => 'admin@raesignature.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
        ]);

        // Seed a User
        \App\Models\User::factory()->create([
            'name' => 'Test User',
            'email' => 'user@raesignature.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
        ]);
    }
}
