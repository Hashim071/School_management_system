<?php

namespace Database\Seeders;

use App\Models\AdmitStudent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdmitStudentSeeder extends Seeder
{
    public function run()
    {
        AdmitStudent::create([
            'name' => 'Michael Hussey',
            'guardian' => 'Mr. Mike',
            'class_id' => 1,
            'section_id' => 1,
            'roll_no' => 101,
            'birthday' => '2010-05-15',
            'gender' => 'Male',
            'address' => '123 Main Street, City, Country',
            'phone_number' => '1234567890',
            'email' => 'mike.hussey@example.com',
            'password' => Hash::make('password123'),
        ]);

        AdmitStudent::create([
            'name' => 'Mike Warner',
            'guardian' => 'Mrs. Trott',
            'class_id' => 1,
            'section_id' => 1,
            'roll_no' => 102,
            'birthday' => '2011-07-20',
            'gender' => 'Female',
            'address' => '456 Oak Street, City, Country',
            'phone_number' => '9876543210',
            'email' => 'mike.warner@example.com',
            'password' => Hash::make('password123'),
        ]);

        AdmitStudent::create([
            'name' => 'Alice Johnson',
            'guardian' => 'Mr. Johnson',
            'class_id' => 2,
            'section_id' => 2,
            'roll_no' => 103,
            'birthday' => '2012-01-10',
            'gender' => 'Female',
            'address' => '789 Pine Street, City, Country',
            'phone_number' => '1122334455',
            'email' => 'alice.johnson@example.com',
            'password' => Hash::make('password123'),
        ]);

        AdmitStudent::create([
            'name' => 'Michael Brown',
            'guardian' => 'Mr. Brown',
            'class_id' => 2,
            'section_id' => 2,
            'roll_no' => 104,
            'birthday' => '2010-03-25',
            'gender' => 'Male',
            'address' => '101 Maple Street, City, Country',
            'phone_number' => '2233445566',
            'email' => 'michael.brown@example.com',
            'password' => Hash::make('password123'),
        ]);

        AdmitStudent::create([
            'name' => 'Emily White',
            'guardian' => 'Mrs. White',
            'class_id' => 1,
            'section_id' => 1,
            'roll_no' => 105,
            'birthday' => '2011-09-12',
            'gender' => 'Female',
            'address' => '202 Birch Street, City, Country',
            'phone_number' => '3344556677',
            'email' => 'emily.white@example.com',
            'password' => Hash::make('password123'),
        ]);

        AdmitStudent::create([
            'name' => 'David Lee',
            'guardian' => 'Mr. Lee',
            'class_id' => 2,
            'section_id' => 2,
            'roll_no' => 106,
            'birthday' => '2010-11-30',
            'gender' => 'Male',
            'address' => '303 Cedar Street, City, Country',
            'phone_number' => '4455667788',
            'email' => 'david.lee@example.com',
            'password' => Hash::make('password123'),
        ]);
    }
}
