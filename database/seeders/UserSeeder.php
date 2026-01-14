<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Role Admin
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('a'),
            'role' => 'admin',
        ]);

        // Role Mentor
        User::create([
            'name' => 'Agus Prasetyo',
            'email' => 'mentor@gmail.com',
            'password' => Hash::make('b'),
            'role' => 'mentor',
        ]);

        // Role Student
        User::create([
            'name' => 'Siti Aminah',
            'email' => 'student@gmail.com',
            'password' => Hash::make('c'),
            'role' => 'student',
        ]);
    }
}
