<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed an Admin
        Admin::create([
            'name' => 'Super Admin',
            'email' => 'admin@raesignature.com',
            'password' => Hash::make('password'),
        ]);

        // Seed a User
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'user@raesignature.com',
            'password' => Hash::make('password'),
        ]);
    }
}
