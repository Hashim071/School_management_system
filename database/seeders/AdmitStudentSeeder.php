<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AdmitStudent;
use App\Models\ManageClass;
use App\Models\ManageSection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdmitStudentSeeder extends Seeder
{
    public function run()
    {
        $classes = [
            'Class 9' => [
                ['name' => 'Michael Hussey', 'gender' => 'Male', 'email' => 'mike.hussey@example.com', 'guardian' => 'Mr. Mike'],
                ['name' => 'Fatima Noor', 'gender' => 'Female', 'email' => 'fatima.noor@example.com', 'guardian' => 'Mr. Noor'],
            ],
            'Class 10' => [
                ['name' => 'Ali Khan', 'gender' => 'Male', 'email' => 'ali.khan@example.com', 'guardian' => 'Mrs. Khan'],
                ['name' => 'Ayesha Raza', 'gender' => 'Female', 'email' => 'ayesha.raza@example.com', 'guardian' => 'Mr. Raza'],
            ],
            'Class 11' => [
                ['name' => 'Hamza Siddiq', 'gender' => 'Male', 'email' => 'hamza.siddiq@example.com', 'guardian' => 'Mrs. Siddiq'],
                ['name' => 'Sarah Ahmed', 'gender' => 'Female', 'email' => 'sarah.ahmed@example.com', 'guardian' => 'Mr. Ahmed'],
            ],
        ];

        $rollNo = 100;

        foreach ($classes as $className => $students) {
            $class = ManageClass::where('name', $className)->first();
            if (!$class) continue;

            $sections = ManageSection::where('class_id', $class->id)->get();
            if ($sections->isEmpty()) continue;

            foreach ($students as $index => $student) {
                $section = $sections[$index % $sections->count()];

                // ✅ Pehle User banao
                $user = User::create([
                    'name' => $student['name'],
                    'email' => $student['email'],
                    'password' => Hash::make('password123'),
                    'role' => 'student',
                ]);

                // ✅ Ab AdmitStudent banao with user_id
                AdmitStudent::create([
                    'user_id'    => $user->id,
                    'name'       => $student['name'],
                    'guardian'   => $student['guardian'],
                    'class_id'   => $class->id,
                    'section_id' => $section->id,
                    'roll_no'    => ++$rollNo,
                    'birthday'   => '2010-01-01',
                    'gender'     => $student['gender'],
                    'address'    => 'Some Address, City',
                    'phone_number' => '03' . rand(100000000, 999999999),
                    'email'      => $student['email'],
                    'password'   => Hash::make('password123'),
                ]);
            }
        }

        $this->command->info('✅ Students admitted successfully into Class 9, 10, and 11.');
    }
}
