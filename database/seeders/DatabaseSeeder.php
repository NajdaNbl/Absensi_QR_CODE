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
        User::firstOrCreate(
            ['email' => 'adminhmpsbisdig@gmail.com'],
            [
                'name' => 'Admin HMPS',
                'password' => bcrypt('@adminhmpsbisdig123_'),
                'role' => 'admin',
            ]
        );
    }
}
