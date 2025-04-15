<?php

namespace Database\Seeders;

use App\Models\Schedule;
use App\Models\ManageClass;
use App\Models\Teacher;
use App\Models\Subject;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    public function run()
    {
        // Get class, teacher, and subject records
        $class1 = ManageClass::where('name', 'Class 9')->first();
        $class2 = ManageClass::where('name', 'Class 10')->first();

        $teacher1 = Teacher::whereHas('staff', function ($q) {
            $q->where('name', 'John Doe');
        })->first();

        $teacher2 = Teacher::whereHas('staff', function ($q) {
            $q->where('name', 'Jane Smith');
        })->first();

        $subject1 = Subject::where('name', 'Mathematics')->first();
        $subject2 = Subject::where('name', 'Science')->first();

        // Validation
        if (!$class1 || !$class2 || !$teacher1 || !$teacher2 || !$subject1 || !$subject2) {
            dd('Error: Missing required class, teacher, or subject data.');
        }

        // Seed sample schedules
        Schedule::create([
            'class_id'    => $class1->id,
            'subject_id'  => $subject1->id,
            'teacher_id'  => $teacher1->id,
            'timings'     => '08:00 - 09:00',
            'start_time'  => '08:00:00',
            'end_time'    => '09:00:00',
            'day'         => 'Mon, Tue',
        ]);

        Schedule::create([
            'class_id'    => $class1->id,
            'subject_id'  => $subject2->id,
            'teacher_id'  => $teacher2->id,
            'timings'     => '09:00 - 10:00',
            'start_time'  => '09:00:00',
            'end_time'    => '10:00:00',
            'day'         => 'Wed, Thu',
        ]);

        Schedule::create([
            'class_id'    => $class2->id,
            'subject_id'  => $subject1->id,
            'teacher_id'  => $teacher1->id,
            'timings'     => '10:00 - 11:00',
            'start_time'  => '10:00:00',
            'end_time'    => '11:00:00',
            'day'         => 'Fri',
        ]);
    }
}
