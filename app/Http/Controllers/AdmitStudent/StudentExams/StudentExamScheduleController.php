<?php

namespace App\Http\Controllers\AdmitStudent\StudentExams;

use App\Models\Subject;
use App\Models\ExamList;
use App\Models\ManageClass;
use App\Models\AdmitStudent;
use App\Models\ExamSchedule;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;


class StudentExamScheduleController extends Controller
{
    public function index()
    {
        $exams = ExamList::all();
        $classes = ManageClass::all();
        $subjects = Subject::all();

        // Get logged-in student
        $student = AdmitStudent::where('email', Auth::user()->email)->first();

        if (!$student) {
            // Agar student na mile to empty collection return karen ya error show karen
            $examSchedules = collect();
        } else {
            // Sirf student ke class ka exam schedule fetch karen
            $examSchedules = ExamSchedule::with(['exam', 'class', 'subject'])
                ->where('class_id', $student->class_id)
                ->get();
        }

        return view('admitstudents.exams.exam_schedule', compact('exams', 'classes', 'subjects', 'examSchedules'));
    }


}
