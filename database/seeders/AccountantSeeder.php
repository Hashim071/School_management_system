<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // Import User model
use App\Models\Staff;
use App\Models\Accountant;
use Illuminate\Support\Facades\Hash;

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
            'experience_years' => 10,
            'password' => 'password123',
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
            'experience_years' => 5,
            'password' => 'password123',
        ]
    ];

    foreach ($accountants as $accountantData) {
        // Create the User first and associate the role
        $user = User::create([
            'name' => $accountantData['name'],
            'email' => $accountantData['email'],
            'password' => Hash::make($accountantData['password']),
            'role' => 'staff',
        ]);

        // Create staff entry linked to the created user
        $staff = Staff::create([
            'user_id' => $user->id,  // Link user to staff
            'staff_type' => 'accountant', // Set staff type to 'accountant'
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
            'specialization' => $accountantData['specialization'],
            'experience_years' => $accountantData['experience_years'],
        ]);
    }
}

}
