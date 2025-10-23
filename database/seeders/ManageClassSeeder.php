<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ManageClass;
use App\Models\Staff; // Ensure we have access to the Staff model

class ManageClassSeeder extends Seeder
{
    public function run()
    {
        // Ensure teachers are already created and fetched by their staff_id
        $teacher1 = Staff::where('name', 'Ali Hassan')->first(); // Adjust names as needed
        $teacher2 = Staff::where('name', 'Sara Khan')->first();
        $teacher3 = Staff::where('name', 'Omar Riaz')->first();

        // Ensure the teachers are found
        if (!$teacher1 || !$teacher2 || !$teacher3) {
            throw new \Exception('One or more teachers not found. Please ensure teachers are seeded before creating classes.');
        }

        // Create classes and assign teachers to them
        $class9 = ManageClass::create([
            'name' => 'Class 9',
            'numeric_name' => 101,
            'teacher_id' => $teacher1->id, // Assign teacher 1 to Class 9
        ]);

        $class10 = ManageClass::create([
            'name' => 'Class 10',
            'numeric_name' => 102,
            'teacher_id' => $teacher2->id, // Assign teacher 2 to Class 10
        ]);

        $class11 = ManageClass::create([
            'name' => 'Class 11',
            'numeric_name' => 103,
            'teacher_id' => $teacher3->id, // Assign teacher 3 to Class 11
        ]);
    }
}
