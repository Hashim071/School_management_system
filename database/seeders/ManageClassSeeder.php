<?php

namespace Database\Seeders;

use App\Models\ManageClass;
use App\Models\Teacher;
use Illuminate\Database\Seeder;

class ManageClassSeeder extends Seeder
{
    public function run()
    {
        // Fetch teachers based on subject specialization or name
        $englishTeacher = Teacher::whereHas('staff', function ($query) {
            $query->where('name', 'Ali Hassan');
        })->first();

        $biologyTeacher = Teacher::whereHas('staff', function ($query) {
            $query->where('name', 'Sara Khan');
        })->first();

        $physicsTeacher = Teacher::whereHas('staff', function ($query) {
            $query->where('name', 'Omar Riaz');
        })->first();

        // Create classes and assign to corresponding teacher (staff_id)
        ManageClass::create([
            'name' => 'Class 9',
            'numeric_name' => 101,
            'teacher_id' => $englishTeacher?->staff_id, // Check for null
        ]);

        ManageClass::create([
            'name' => 'Class 10',
            'numeric_name' => 102,
            'teacher_id' => $biologyTeacher?->staff_id,
        ]);

        ManageClass::create([
            'name' => 'Class 11',
            'numeric_name' => 103,
            'teacher_id' => $physicsTeacher?->staff_id,
        ]);
    }
}
