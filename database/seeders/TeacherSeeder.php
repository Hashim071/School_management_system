<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Staff;
use App\Models\Teacher;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class TeacherSeeder extends Seeder
{
    public function run()
    {
        // Fetch the admin user dynamically
        $adminUser = User::where('role', 'owner')->first();

        if (!$adminUser) {
            throw new \Exception("Admin user not found! Please ensure the admin user is created before seeding teachers.");
        }

        // Define teachers to seed
        $teachers = [
            [
                'name' => 'Ali Hassan',
                'email' => 'ali.hassan@example.com',
                'phone' => '3216549870',
                'birthday' => '1982-03-22',
                'gender' => 'Male',
                'address' => '12 Elm Street, City, Country',
                'salary' => 52000,
                'joining_date' => now(),
                'status' => 'active',
                'image' => 'assets/images/logo/ali_hassan.jpeg',
                'subject_specialization' => 'English Literature',
                'experience_years' => 12,
                'password' => Hash::make('ali12345'),
            ],
            [
                'name' => 'Sara Khan',
                'email' => 'sara.khan@example.com',
                'phone' => '9876543210',
                'birthday' => '1991-11-05',
                'gender' => 'Female',
                'address' => '45 Maple Avenue, City, Country',
                'salary' => 57000,
                'joining_date' => now(),
                'status' => 'active',
                'image' => 'images/teachers/sara_khan.jpg',
                'subject_specialization' => 'Biology',
                'experience_years' => 9,
                'password' => Hash::make('sara6789'),
            ],
            [
                'name' => 'Omar Riaz',
                'email' => 'omar.riaz@example.com',
                'phone' => '4567891230',
                'birthday' => '1988-06-12',
                'gender' => 'Male',
                'address' => '78 Pine Road, City, Country',
                'salary' => 48000,
                'joining_date' => now(),
                'status' => 'active',
                'image' => 'images/teachers/omar_riaz.jpg',
                'subject_specialization' => 'Physics',
                'experience_years' => 7,
                'password' => Hash::make('omar2023'),
            ],
        ];

        DB::beginTransaction();

        try {
            foreach ($teachers as $teacherData) {
                // Create the user record for the teacher
                $teacherUser = User::create([
                    'name' => $teacherData['name'],
                    'email' => $teacherData['email'],
                    'password' => $teacherData['password'],
                    'role' => 'staff', // Role as 'staff' for teachers
                ]);

                // Create the staff entry for the teacher (directly linking the teacher data)
                $staff = Staff::create([
                    'user_id' => $teacherUser->id,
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

                // Create the teacher entry and link it to staff and the subject specialization
                Teacher::create([
                    'staff_id' => $staff->id, // Link the teacher to the staff
                    'subject_specialization' => $teacherData['subject_specialization'],
                    'experience_years' => $teacherData['experience_years'],
                    'user_id' => $teacherUser->id, // Add the user_id to link the teacher
                ]);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }
}

