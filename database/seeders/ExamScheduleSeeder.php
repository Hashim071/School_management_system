<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ExamSchedule;
use App\Models\ExamList;
use App\Models\ManageClass;
use App\Models\Subject;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class ExamScheduleSeeder extends Seeder
{
    public function run()
    {
        $exams = ExamList::all();
        $classes = ManageClass::all();

        foreach ($exams as $exam) {
            foreach ($classes as $class) {

                // ✅ Only get subjects that belong to this specific class
                $classSubjects = Subject::where('class_id', $class->id)->get();

                foreach ($classSubjects as $subject) {
                    DB::table('exam_schedules')->insert([
                        'exam_id'    => $exam->id,
                        'class_id'   => $class->id,
                        'subject_id' => $subject->id,
                        'exam_date'  => Carbon::now()->addDays(rand(1, 30))->format('Y-m-d'),
                        'start_time' => Carbon::createFromTime(rand(9, 11), 0)->format('H:i'),
                        'end_time'   => Carbon::createFromTime(rand(12, 14), 0)->format('H:i'),
                        'room_no'    => 'LR-' . rand(10, 50),
                    ]);
                }
            }
        }

        $this->command->info('🎯 Exam schedules seeded successfully with proper class-subject mapping!');
    }
}

