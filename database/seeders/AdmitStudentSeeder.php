<?php

namespace Database\Seeders;

use App\Models\AdmitStudent;
use App\Models\User;
use App\Models\ManageSection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdmitStudentSeeder extends Seeder
{
    public function run()
    {
        // Fetch sections for class 1 and 2
        $class1Sections = ManageSection::where('class_id', 1)->get();
        $class2Sections = ManageSection::where('class_id', 2)->get();

        // Seed students for class 1
        $student1 = AdmitStudent::create([
            'name' => 'Michael Hussey',
            'guardian' => 'Mr. Mike',
            'class_id' => 1,
            'section_id' => $class1Sections->first()->id, // Assign to the first section
            'roll_no' => 101,
            'birthday' => '2010-05-15',
            'gender' => 'Male',
            'address' => '123 Main Street, City, Country',
            'phone_number' => '1234567890',
            'email' => 'mike.hussey@example.com',
            'password' => Hash::make('password123'),
        ]);

        // Create a corresponding User record for the student
        User::create([
            'name' => 'Michael Hussey',
            'email' => 'mike.hussey@example.com',
            'password' => Hash::make('password123'),
            'role' => 'student', // Ensure the role is 'student'
        ]);

        // Repeat for other students
        $student2 = AdmitStudent::create([
            'name' => 'Mike Warner',
            'guardian' => 'Mrs. Trott',
            'class_id' => 1,
            'section_id' => $class1Sections->get(1)->id, // Assign to the second section
            'roll_no' => 102,
            'birthday' => '2011-07-20',
            'gender' => 'Female',
            'address' => '456 Oak Street, City, Country',
            'phone_number' => '9876543210',
            'email' => 'mike.warner@example.com',
            'password' => Hash::make('password123'),
        ]);

        User::create([
            'name' => 'Mike Warner',
            'email' => 'mike.warner@example.com',
            'password' => Hash::make('password123'),
            'role' => 'student', // Set role as 'student'
        ]);

        // Continue for other students...
    }
}

