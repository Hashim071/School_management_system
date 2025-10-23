<?php

namespace Database\Seeders;

use App\Models\Staff;
use App\Models\Teacher;
use App\Models\Accountant;
use App\Models\User;
use App\Models\ManageClass;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StaffSeeder extends Seeder
{
    public function run()
    {
        // Fetch the admin user dynamically
        $adminUser = User::where('role', 'owner')->first();

        if (!$adminUser) {
            throw new \Exception("Admin user not found! Please ensure the admin user is created before seeding staff.");
        }

        // Ensure ManageClass records are created first and fetch their IDs
        $class9 = ManageClass::where('name', 'Class 9')->first();
        $class10 = ManageClass::where('name', 'Class 10')->first();
        $class11 = ManageClass::where('name', 'Class 11')->first();

        // Ensure classes are not null
        if (!$class9 || !$class10 || !$class11) {
            throw new \Exception('One or more classes not found. Ensure that ManageClassSeeder has run successfully.');
        }

        // Define staff (teachers and accountants) to seed
        $staffData = [
            // Teachers
            [
                'staff_type' => 'teacher',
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
                'class_id' => $class9->id,  // Assign class 9
                'role' => 'staff',  // Role as 'staff' for teachers
            ],
            [
                'staff_type' => 'teacher',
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
                'class_id' => $class10->id,  // Assign class 10
                'role' => 'staff',  // Role as 'staff' for teachers
            ],
            [
                'staff_type' => 'teacher',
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
                'class_id' => $class11->id,  // Assign class 11
                'role' => 'staff',  // Role as 'staff' for teachers
            ],
            // Accountants
            [
                'staff_type' => 'accountant',
                'name' => 'David Miller',
                'email' => 'david.miller@example.com',
                'phone' => '7788990011',
                'birthday' => '1980-05-12',
                'gender' => 'Male',
                'address' => '23 Oak Street, City, Country',
                'salary' => 62000,
                'joining_date' => now(),
                'status' => 'active',
                'certification' => 'CPA',
                'specialization' => 'Financial Accounting',
                'experience_years' => 12,
                'password' => Hash::make('password123'),
                'role' => 'staff', // Role as 'staff' for accountants
            ],
            [
                'staff_type' => 'accountant',
                'name' => 'Sophia Lee',
                'email' => 'sophia.lee@example.com',
                'phone' => '5566778899',
                'birthday' => '1990-08-15',
                'gender' => 'Female',
                'address' => '45 Maple Avenue, City, Country',
                'salary' => 59000,
                'joining_date' => now(),
                'status' => 'active',
                'certification' => 'ACCA',
                'specialization' => 'Audit',
                'experience_years' => 7,
                'password' => Hash::make('password123'),
                'role' => 'staff',  // Role as 'staff' for accountants
            ]
        ];

        DB::beginTransaction();

        try {
            foreach ($staffData as $data) {
                // Create the user record
                $user = User::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => $data['password'],
                    'role' => $data['role'], // 'staff' for both teachers and accountants
                ]);

                // Create the staff entry
                $staff = Staff::create([
                    'user_id' => $user->id,
                    'staff_type' => $data['staff_type'],
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'birthday' => $data['birthday'],
                    'gender' => $data['gender'],
                    'address' => $data['address'],
                    'salary' => $data['salary'],
                    'joining_date' => $data['joining_date'],
                    'status' => $data['status'],
                    'image' => $data['image'] ?? null,
                    'password' => $data['password'] ?? null,
                ]);

                // Create teacher or accountant entry based on the staff type
                if ($data['staff_type'] === 'teacher') {
                    Teacher::create([
                        'staff_id' => $staff->id,
                        'subject_specialization' => $data['subject_specialization'],
                        'experience_years' => $data['experience_years'],
                        'user_id' => $user->id,
                        'class_id' => $data['class_id'],
                    ]);
                } else {
                    Accountant::create([
                        'staff_id' => $staff->id,
                        'certification' => $data['certification'],
                        'specialization' => $data['specialization'],
                        'experience_years' => $data['experience_years'],
                    ]);
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }
}

