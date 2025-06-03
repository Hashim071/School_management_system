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
                'password' => Hash::make('ali12345')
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
                'password' => Hash::make('sara6789')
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
                'password' => Hash::make('omar2023')
            ],
            [
                'name' => 'Ayesha Siddiqui',
                'email' => 'ayesha.siddiqui@example.com',
                'phone' => '6543217890',
                'birthday' => '1993-09-18',
                'gender' => 'Female',
                'address' => '90 Cedar Lane, City, Country',
                'salary' => 53000,
                'joining_date' => now(),
                'status' => 'active',
                'image' => 'images/teachers/ayesha_siddiqui.jpg',
                'subject_specialization' => 'Chemistry',
                'experience_years' => 6,
                'password' => Hash::make('ayesha2023')
            ],
            [
                'name' => 'Bilal Ahmed',
                'email' => 'bilal.ahmed@example.com',
                'phone' => '7891234560',
                'birthday' => '1987-01-30',
                'gender' => 'Male',
                'address' => '34 Birch Street, City, Country',
                'salary' => 56000,
                'joining_date' => now(),
                'status' => 'active',
                'image' => 'images/teachers/bilal_ahmed.jpg',
                'subject_specialization' => 'History',
                'experience_years' => 11,
                'password' => Hash::make('bilal2023')
            ],
        ];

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
