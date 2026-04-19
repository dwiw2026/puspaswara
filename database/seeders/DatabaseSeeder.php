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
        if (User::count() == 0) {
            User::create([
                'name' => 'Super Administrator',
                'email' => 'admin@websitesekolah.test',
                'password' => Hash::make('password123'),
                'role' => 'superadmin'
            ]);
        }
    }
}
