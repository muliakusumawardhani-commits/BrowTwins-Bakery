<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nama' => 'Admin Bakery',
            'email' => 'admin@bakery.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        User::create([
            'nama' => 'Management Bakery',
            'email' => 'management@bakery.com',
            'password' => Hash::make('management123'),
            'role' => 'management',
        ]);
    }
}