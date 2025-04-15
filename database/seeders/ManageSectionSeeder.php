<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ManageSection;
use App\Models\ManageClass;
use App\Models\Teacher;

class ManageSectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Get all existing classes and teachers (make sure teachers have a valid staff ID)
        $classes = ManageClass::all();
        $teachers = Teacher::all();  // Ensure this has teachers with valid staff IDs

        // Generate section names starting from 'A'
        $sectionNames = range('A', 'Z');
        $index = 0;

        foreach ($classes as $class) {
            foreach ($teachers as $teacher) {
                // Ensure we don't exceed the available section names
                if ($index >= count($sectionNames)) {
                    break 2; // Exit both loops if there are no more section names
                }

                // Make sure teacher has a valid staff ID (it should be assigned when teachers are created)
                if ($teacher->staff_id) {
                    ManageSection::create([
                        'name' => $sectionNames[$index],
                        'class_id' => $class->id,
                        'teacher_id' => $teacher->staff_id, // Use the staff_id for the teacher
                    ]);
                    $index++;
                }
            }
        }
    }
}
