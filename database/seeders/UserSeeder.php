<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@edunest.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Prof. Ahmed',
            'email' => 'teacher@edunest.test',
            'password' => Hash::make('password'),
            'role' => 'teacher',
            'bio' => 'Senior software engineer with 15 years of experience in web development.',
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Dr. Sara Khan',
            'email' => 'teacher2@edunest.test',
            'password' => Hash::make('password'),
            'role' => 'teacher',
            'bio' => 'UI/UX specialist and frontend developer.',
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        User::create([
            'name' => 'John Doe',
            'email' => 'student@edunest.test',
            'password' => Hash::make('password'),
            'role' => 'student',
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Jane Smith',
            'email' => 'student2@edunest.test',
            'password' => Hash::make('password'),
            'role' => 'student',
            'email_verified_at' => now(),
            'is_active' => true,
        ]);
    }
}
