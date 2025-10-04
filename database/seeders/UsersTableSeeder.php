<?php

namespace Database\Seeders;

use App\Models\Users;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Users::create([
            'username' => 'Admin User',
            'email' => 'hello@rweb.solutions',
            'password' => Hash::make('*'), // Use a secure password in production
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),

        ]);
    }
}
