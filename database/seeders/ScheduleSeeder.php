<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Schedule;
use App\Models\Teacher;
use App\Models\ManageClass;
use App\Models\Subject;

class ScheduleSeeder extends Seeder
{
    public function run()
    {
        $teachers = Teacher::all();
        $classes = ManageClass::all();
        $subjects = Subject::all();

        if ($teachers->isEmpty() || $classes->isEmpty() || $subjects->isEmpty()) {
            $this->command->error('Please seed teachers, classes, and subjects tables first.');
            return;
        }

        $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        $teacherIndex = 0;

        foreach ($classes as $class) {
            // Filter subjects specifically linked to this class
            $classSubjects = $subjects->where('class_id', $class->id);

            if ($classSubjects->isEmpty()) {
                $this->command->warn("⚠️ No subjects found for class: {$class->name}");
                continue;
            }

            foreach ($classSubjects as $subject) {
                // Get teacher in round-robin fashion
                $teacher = $teachers[$teacherIndex % $teachers->count()];

                // Random timing logic
                $startHour = rand(8, 13);
                $startTime = sprintf('%02d:00:00', $startHour);
                $endTime = sprintf('%02d:00:00', $startHour + 1);
                $timings = date('g:i A', strtotime($startTime)) . ' - ' . date('g:i A', strtotime($endTime));
                $day = $days[array_rand($days)];

                Schedule::create([
                    'teacher_id' => $teacher->id,
                    'class_id' => $class->id,
                    'subject_id' => $subject->id,
                    'timings' => $timings,
                    'start_time' => $startTime,
                    'end_time' => $endTime,
                    'day' => $day,
                ]);

                $this->command->line("✔ Scheduled: {$subject->name} for {$class->name} with {$teacher->staff->name} on {$day} at {$timings}");

                $teacherIndex++;
            }
        }

        $this->command->info('✅ Schedules seeded successfully for each class and subject.');
    }
}
