<?php

namespace Database\Seeders;

use App\Models\MarksEntry;
use App\Models\AdmitStudent;
use App\Models\ExamList;
use App\Models\Subject;
use Illuminate\Database\Seeder;

class MarksEntrySeeder extends Seeder
{
    public function run(): void
    {
        $students = AdmitStudent::all();
        $exams = ExamList::all();
        $subjects = Subject::all();

        foreach ($students as $student) {
            foreach ($exams as $exam) {
                foreach ($subjects->where('class_id', $student->class_id) as $subject) {
                    $totalMarks = 100;
                    $obtainedMarks = rand(30, 100);
                    $percentage = ($obtainedMarks / $totalMarks) * 100;

                    // Grade logic
                    $grade = match (true) {
                        $percentage < 40 => 'F',
                        $percentage < 50 => 'D',
                        $percentage < 60 => 'C',
                        $percentage < 70 => 'B',
                        $percentage < 80 => 'A',
                        default => 'A+',
                    };

                    MarksEntry::updateOrCreate(
                        [
                            'student_id' => $student->id,
                            'class_id' => $student->class_id,
                            'exam_id' => $exam->id,
                            'subject_id' => $subject->id,
                        ],
                        [
                            'obtained_marks' => $obtainedMarks,
                            'total_marks' => $totalMarks,
                            'percentage' => $percentage,
                            'grade' => $grade,
                        ]
                    );
                }
            }
        }
    }
}

