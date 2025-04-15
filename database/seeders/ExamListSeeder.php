<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ExamList;
use App\Models\AcademicSession; // Import the AcademicSession model
use Carbon\Carbon;

class ExamListSeeder extends Seeder
{
    public function run()
    {
        // Fetch the first academic session (or adjust as per your requirement)
        $academicSessionId = AcademicSession::first()->id;  // Get the first academic session ID

        // Check if an academic session exists before seeding
        if ($academicSessionId) {
            ExamList::insert([
                [
                    'name' => 'Midterm Exam',
                    'exam_date' => Carbon::parse('2025-04-10'),
                    'academic_session_id' => $academicSessionId,  // Add academic session ID
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Final Exam',
                    'exam_date' => Carbon::parse('2025-06-20'),
                    'academic_session_id' => $academicSessionId,  // Add academic session ID
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Semester Assessment',
                    'exam_date' => Carbon::parse('2025-05-15'),
                    'academic_session_id' => $academicSessionId,  // Add academic session ID
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Mock Test',
                    'exam_date' => Carbon::parse('2025-03-30'),
                    'academic_session_id' => $academicSessionId,  // Add academic session ID
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        } else {
            // Handle the case where no academic session is found
            \Log::error('No academic session found for seeding exams.');
        }
    }
}
