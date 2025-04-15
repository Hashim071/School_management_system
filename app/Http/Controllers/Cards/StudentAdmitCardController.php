<?php

namespace App\Http\Controllers\Cards;

use App\Models\Subject;
use App\Models\ExamList;
use App\Models\ManageClass;
use App\Models\AdmitStudent;
use App\Models\ExamSchedule;
use Illuminate\Http\Request;
use App\Models\ManageSection;
use App\Http\Controllers\Controller;

class StudentAdmitCardController extends Controller
{
    public function generateForm()
    {
        $exams = ExamList::all();
        $classes = ManageClass::all();  // Fetching all classes
        return view('cards.student_admit_card', compact('exams', 'classes'));  // Passing to the view
    }

    public function fetchSections(Request $request)
    {
        $sections = ManageSection::where('class_id', $request->class_id)->get();
        return response()->json($sections);
    }

    public function fetchStudents(Request $request)
    {
        $students = AdmitStudent::where('class_id', $request->class_id)->get();
        return response()->json($students);
    }

    public function generateAdmitCard(Request $request)
    {
        $student = AdmitStudent::with('manageClass', 'manageSection')->find($request->student_id);

        $exam = ExamList::find($request->exam_id);

        $subjects = Subject::where('class_id', $request->class_id)->get();

        $examSchedules = ExamSchedule::with(['exam', 'class', 'subject'])
            ->where('exam_id', $request->exam_id)
            ->where('class_id', $request->class_id)
            ->get();

        $exams = ExamList::all();
        $classes = ManageClass::all();

        $generated = true;

        return view('cards.student_admit_card', compact('student', 'subjects', 'exam', 'examSchedules', 'exams', 'classes', 'generated'));
    }



}
