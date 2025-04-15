<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Staff;
use App\Models\Accountant;

class AccountantSeeder extends Seeder
{
    public function run()
    {
        $accountants = [
            [
                'name' => 'Robert Johnson',
                'email' => 'robert.johnson@example.com',
                'phone' => '1122334455',
                'birthday' => '1982-06-20',
                'gender' => 'Male',
                'address' => '789 Street, City, Country',
                'salary' => 60000,
                'joining_date' => now(),
                'status' => 'active',
                'certification' => 'CPA',
                'specialization' => 'Taxation',
                'experience_years' => 10
            ],
            [
                'name' => 'Emily Davis',
                'email' => 'emily.davis@example.com',
                'phone' => '6677889900',
                'birthday' => '1992-03-25',
                'gender' => 'Female',
                'address' => '1011 Avenue, City, Country',
                'salary' => 58000,
                'joining_date' => now(),
                'status' => 'active',
                'certification' => 'ACCA',
                'specialization' => 'Audit',
                'experience_years' => 5
            ]
        ];

        foreach ($accountants as $accountantData) {
            // Create staff entry first
            $staff = Staff::create([
                'user_id' => 1, // Assuming admin created them, change as needed
                'staff_type' => 'accountant',
                'name' => $accountantData['name'],
                'email' => $accountantData['email'],
                'phone' => $accountantData['phone'],
                'birthday' => $accountantData['birthday'],
                'gender' => $accountantData['gender'],
                'address' => $accountantData['address'],
                'salary' => $accountantData['salary'],
                'joining_date' => $accountantData['joining_date'],
                'status' => $accountantData['status']
            ]);

            // Create accountant entry linked to staff
            Accountant::create([
                'staff_id' => $staff->id,
                'certification' => $accountantData['certification'],
                'specialization' => $accountantData['specialization'], // Add specialization
                'experience_years' => $accountantData['experience_years'] // Add experience_years
            ]);
        }
    }
}
