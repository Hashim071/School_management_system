<?php


namespace App\Http\Controllers\AdmitStudent\Subject;

use App\Models\Subject;
use App\Models\AdmitStudent;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class StudentSubjectController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $student = AdmitStudent::where('email', $user->email)->first();

        if (!$student) {
            abort(404, 'Student not found');
        }

        $subjects = Subject::with(['manageClass', 'teacher.staff'])
            ->where('class_id', $student->class_id)
            ->get();

        return view('admitstudents.subjects.subject', compact('subjects'));
    }
}

