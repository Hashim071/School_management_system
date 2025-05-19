<?php

namespace App\Http\Controllers\AdmitStudent\StudentExams;

use App\Models\ExamList;
use App\Models\MarksEntry;
use App\Models\AdmitStudent;
use App\Models\AcademicSession;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class StudentMarkSheetController extends Controller
{
    public function showMarkSheet()
    {
        $user = Auth::user();
        if ($user->role !== 'student') {
            abort(403, 'Unauthorized access');
        }

        $student = AdmitStudent::with(['manageClass', 'manageSection'])
            ->where('email', $user->email)
            ->firstOrFail();

        // Fetch available academic sessions
        $academicSessions = AcademicSession::all(); // Adjust based on your model and database structure

        // Fetch exams available for the student based on session or other criteria
        $exams = ExamList::all(); // Adjust based on your model and database structure

        // Get marks based on selected academic session and exam
        $marks = MarksEntry::with(['subject', 'exam'])
            ->where('student_id', $student->id)
            ->get()
            ->groupBy('exam_id');

        return view('admitstudents.exams.mark_sheet', compact('student', 'marks', 'academicSessions', 'exams'));
    }



}
