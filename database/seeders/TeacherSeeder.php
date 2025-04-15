<?php

namespace Database\Seeders;

use App\Models\Staff;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TeacherSeeder extends Seeder
{
    public function run()
    {
        // Fetch the admin user dynamically
        $adminUser = User::where('role', 'owner')->first();

        if (!$adminUser) {
            throw new \Exception("Admin user not found! Please ensure the admin user is created before seeding teachers.");
        }

        $teachers = [
            [
                'name' => 'John Doe',
                'email' => 'john.doe@example.com',
                'phone' => '1234567891',
                'birthday' => '1985-07-10',
                'gender' => 'Male',
                'address' => '123 Street, City, Country',
                'salary' => 50000,
                'joining_date' => now(),
                'status' => 'active',
                'image' => 'assets/images/logo/john_doe.jpeg',
                'subject_specialization' => 'Mathematics',
                'experience_years' => 10,
                'password' => Hash::make('teacher123') // Add password here
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane.smith@example.com',
                'phone' => '0987654321',
                'birthday' => '1990-12-15',
                'gender' => 'Female',
                'address' => '456 Avenue, City, Country',
                'salary' => 55000,
                'joining_date' => now(),
                'status' => 'active',
                'image' => 'images/teachers/jane_smith.jpg',
                'subject_specialization' => 'Science',
                'experience_years' => 8,
                'password' => Hash::make('teacher456') // Add password here
            ]
        ];

        // Start a transaction to ensure atomicity
        DB::beginTransaction();

        try {
            foreach ($teachers as $teacherData) {
                // Create the user record for the teacher first
                $teacherUser = User::create([
                    'name' => $teacherData['name'],
                    'email' => $teacherData['email'],
                    'password' => $teacherData['password'],
                    'role' => 'staff', // Role as 'staff' for teachers
                ]);

                // Create the staff entry for the teacher
                $staff = Staff::create([
                    'user_id' => $adminUser->id,
                    'staff_type' => 'teacher',
                    'name' => $teacherData['name'],
                    'email' => $teacherData['email'],
                    'phone' => $teacherData['phone'],
                    'birthday' => $teacherData['birthday'],
                    'gender' => $teacherData['gender'],
                    'address' => $teacherData['address'],
                    'salary' => $teacherData['salary'],
                    'joining_date' => $teacherData['joining_date'],
                    'status' => $teacherData['status'],
                    'image' => $teacherData['image'],
                ]);

                // Create the Teacher entry linked to the staff
                Teacher::create([
                    'staff_id' => $staff->id, // Link the teacher to the staff
                    'subject_specialization' => $teacherData['subject_specialization'],
                    'experience_years' => $teacherData['experience_years']
                ]);
            }

            // Commit the transaction if everything is successful
            DB::commit();
        } catch (\Exception $e) {
            // Rollback the transaction if any error occurs
            DB::rollback();
            throw $e;
        }
    }
}
