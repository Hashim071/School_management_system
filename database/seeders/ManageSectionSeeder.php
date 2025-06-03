<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ManageSection;
use App\Models\ManageClass;
use App\Models\Teacher;

class ManageSectionSeeder extends Seeder
{
    public function run()
    {
        $classes = ManageClass::all();
        $teachers = Teacher::all();

        if ($classes->isEmpty() || $teachers->isEmpty()) {
            $this->command->warn('No classes or teachers available to seed sections.');
            return;
        }

        $sectionNames = range('A', 'Z');
        $sectionIndex = 0;
        $teacherIndex = 0;

        foreach ($classes as $class) {
            // Create 2 sections per class
            for ($i = 0; $i < 2; $i++) {
                if ($sectionIndex >= count($sectionNames)) break;

                $teacher = $teachers[$teacherIndex % $teachers->count()];

                ManageSection::create([
                    'name' => $sectionNames[$sectionIndex],
                    'class_id' => $class->id,
                    'teacher_id' => $teacher->staff_id,
                ]);

                $sectionIndex++;
                $teacherIndex++;
            }
        }

        $this->command->info('Sections seeded successfully: 2 per class.');
    }
}
