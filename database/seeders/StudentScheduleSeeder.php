<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AdmitStudent;
use App\Models\ManageClass;
use App\Models\ManageSection;
use App\Models\Schedule;
use App\Models\StudentSchedule;

class StudentScheduleSeeder extends Seeder
{
    public function run()
{
    $students = AdmitStudent::all();
    $schedules = Schedule::with('manageClass', 'manageSection')->get();

    if ($students->isEmpty() || $schedules->isEmpty()) {
        $this->command->warn('No students or schedules available to seed student_schedules.');
        return;
    }

    foreach ($students as $student) {
        $assignedSchedules = $schedules->random(min(2, $schedules->count()));

        foreach ($assignedSchedules as $schedule) {
            // ✅ Skip if manageClass or manageSection is missing
            if (!$schedule->manageClass || !$schedule->manageSection) {
                continue;
            }

            StudentSchedule::updateOrCreate(
                [
                    'student_id' => $student->id,
                    'schedule_id' => $schedule->id,
                ],
                [
                    'class_id' => $schedule->manageClass->id,
                    'section_id' => $schedule->manageSection->id,
                ]
            );
        }
    }

    $this->command->info('Student schedules seeded successfully.');
}


}
