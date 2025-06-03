<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\ManageClass;
use App\Models\Teacher;

class SubjectSeeder extends Seeder
{
    public function run()
    {
        $classes = ManageClass::whereIn('name', ['Class 9', 'Class 10', 'Class 11'])->get();
        $teachers = Teacher::all();

        if ($classes->isEmpty() || $teachers->isEmpty()) {
            $this->command->error('Classes or teachers not available. Please run ManageClassSeeder and TeacherSeeder first.');
            return;
        }

        $subjectMap = [
            'Class 9' => ['English', 'Mathematics', 'Biology'],
            'Class 10' => ['Physics', 'Chemistry', 'Urdu'],
            'Class 11' => ['Computer Science', 'Islamic Studies', 'Business Math'],
        ];

        $teacherIndex = 0;

        foreach ($classes as $class) {
            $subjectNames = $subjectMap[$class->name] ?? [];

            foreach ($subjectNames as $subjectName) {
                $teacher = $teachers[$teacherIndex % $teachers->count()];

                Subject::create([
                    'name' => $subjectName,
                    'class_id' => $class->id,
                    'teacher_id' => $teacher->id,
                ]);

                $teacherIndex++;
            }
        }

        $this->command->info('✅ Subjects seeded successfully for Class 9, 10, and 11.');
    }
}
