<?php


namespace App\Http\Controllers\AdmitStudent\Subject;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Subject;

class StudentSubjectController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Assuming AdmitStudent model is linked to the user by email or user_id
        $student = \App\Models\AdmitStudent::where('email', $user->email)->first();

        if (!$student) {
            abort(404, 'Student not found');
        }

        // Load subjects for student's class with related class and teacher (with staff)
        $subjects = Subject::with(['manageClass', 'teacher.staff'])
            ->where('class_id', $student->class_id) // assuming class_id is on AdmitStudent
            ->get();

        return view('admitstudents.subjects.subject', compact('subjects'));
    }
}

