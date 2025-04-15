<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Teacher;
use App\Models\Accountant;
use App\Models\Staff;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // Seeding the Admin Owner
        User::create([
            'name' => 'Admin Owner',
            'email' => 'owner@example.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
        ]);

        // Seeding the Staff User (e.g., Teacher, Accountant)
        $staffUser = User::create([
            'name' => 'John Staff',
            'email' => 'staff@example.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
        ]);

        // Seeding the Student User
        User::create([
            'name' => 'Student User',
            'email' => 'student@example.com',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        // Seeding Teacher User with specific attributes
        $teacherUser = User::create([
            'name' => 'Teacher John Doe',
            'email' => 'teacher@example.com',
            'password' => Hash::make('password123'),
            'role' => 'staff', // Role assigned as 'staff' (you can adjust this role logic)
        ]);

    }
}
