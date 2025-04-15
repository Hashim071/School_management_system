<?php

namespace App\Http\Controllers\Exams;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AcademicSession;
use App\Models\ExamList;
use App\Models\ManageClass;
use App\Models\ManageSection;
use App\Models\AdmitStudent;
use App\Models\MarksEntry;

class MarkSheetController extends Controller
{
    // Show marksheet filter form
    public function generateForm()
    {
        $sessions = AcademicSession::all();
        $exams = ExamList::all();
        $classes = ManageClass::all();

        return view('exams.mark_sheet', compact('sessions', 'exams', 'classes'));
    }

    // Fetch sections by class
    public function fetchSections(Request $request)
    {
        return response()->json(
            ManageSection::select('id', 'name')->where('class_id', $request->class_id)->get()
        );
    }

    public function fetchStudents(Request $request)
    {
        return response()->json(
            AdmitStudent::select('id', 'name', 'roll_no')->where('section_id', $request->section_id)->get()
        );
    }

    // Generate the actual marksheet
    public function generateMarkSheet(Request $request)
    {
        $request->validate([
            'academic_session_id' => 'required',
            'exam_id' => 'required',
            'class_id' => 'required',
            'section_id' => 'required',
            'student_id' => 'required',
        ]);

        $student = AdmitStudent::with(['manageClass', 'manageSection'])->find($request->student_id);
        $marks = MarksEntry::with(['subject', 'exam'])
            ->where('exam_id', $request->exam_id)
            ->where('class_id', $request->class_id)
            ->where('student_id', $request->student_id)
            ->get();

        $sessions = AcademicSession::all();
        $exams = ExamList::all();
        $classes = ManageClass::all();

        $generated = true;

        return view('exams.mark_sheet', compact(
            'sessions',
            'exams',
            'classes',
            'student',
            'marks',
            'request',
            'generated'
        ));
    }
}
