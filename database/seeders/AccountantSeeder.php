<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Staff;
use App\Models\Accountant;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AccountantSeeder extends Seeder
{
    public function run()
    {
        // Define accountants to seed
        $accountants = [
            [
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
            ],
            [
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
            ],
            [
                'name' => 'Michael Brown',
                'email' => 'michael.brown@example.com',
                'phone' => '9988776655',
                'birthday' => '1985-11-03',
                'gender' => 'Male',
                'address' => '67 Birch Road, City, Country',
                'salary' => 61000,
                'joining_date' => now(),
                'status' => 'active',
                'certification' => 'CMA',
                'specialization' => 'Management Accounting',
                'experience_years' => 9,
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Emma Wilson',
                'email' => 'emma.wilson@example.com',
                'phone' => '4433221100',
                'birthday' => '1993-02-21',
                'gender' => 'Female',
                'address' => '89 Pine Street, City, Country',
                'salary' => 57000,
                'joining_date' => now(),
                'status' => 'active',
                'certification' => 'CPA',
                'specialization' => 'Taxation',
                'experience_years' => 5,
                'password' => Hash::make('password123'),
            ],
        ];

        DB::beginTransaction();

        try {
            foreach ($accountants as $accountantData) {
                // Create the user record for the accountant
                $accountantUser = User::create([
                    'name' => $accountantData['name'],
                    'email' => $accountantData['email'],
                    'password' => $accountantData['password'],
                    'role' => 'staff', // Role as 'staff' for accountants
                ]);

                // Create the staff entry for the accountant
                $staff = Staff::create([
                    'user_id' => $accountantUser->id,
                    'staff_type' => 'accountant', // Set staff type to 'accountant'
                    'name' => $accountantData['name'],
                    'email' => $accountantData['email'],
                    'phone' => $accountantData['phone'],
                    'birthday' => $accountantData['birthday'],
                    'gender' => $accountantData['gender'],
                    'address' => $accountantData['address'],
                    'salary' => $accountantData['salary'],
                    'joining_date' => $accountantData['joining_date'],
                    'status' => $accountantData['status'],
                ]);

                // Create the accountant entry and link it to staff
                Accountant::create([
                    'staff_id' => $staff->id,
                    'certification' => $accountantData['certification'],
                    'specialization' => $accountantData['specialization'],
                    'experience_years' => $accountantData['experience_years'],
                ]);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }
}
