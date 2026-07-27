<?php

namespace Database\Seeders;

use App\Enums\UserRole;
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
        User::query()->updateOrCreate([
            'email' => 'analyst@vanka.test',
        ], [
            'name' => 'Analista VANKA',
            'password' => Hash::make('password'),
            'role' => UserRole::Analyst,
        ]);

        User::query()->updateOrCreate([
            'email' => 'admin@vanka.test',
        ], [
            'name' => 'Admin VANKA',
            'password' => Hash::make('password'),
            'role' => UserRole::Admin,
        ]);
    }
}
