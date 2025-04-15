<?php

namespace App\Http\Controllers\Teacher\Exams;

use App\Models\ExamList;
use Illuminate\Http\Request;
use App\Models\AcademicSession;
use App\Http\Controllers\Controller;

class TeacherExamListController extends Controller
{
    public function index()
    {
        // Retrieve exams with their academic session
        $exams = ExamList::with('academicSession')->paginate(10);

        // Retrieve all academic sessions (academic years)
        $academicYears = AcademicSession::all();

        return view('teachers.exams.exam_list', compact('exams', 'academicYears'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'exam_date' => 'required|date',
            'academic_session_id' => 'required|exists:academic_sessions,id', // Validate academic session
        ]);

        ExamList::create($request->all());

        return redirect()->route('teachers.exams.index')->with('success', 'Exam added successfully');
    }

    public function update(Request $request, ExamList $exam)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'exam_date' => 'required|date',
            'academic_session_id' => 'required|exists:academic_sessions,id', // Validate academic session
        ]);

        $exam->update($request->all());

        return redirect()->route('teachers.exams.index')->with('success', 'Exam updated successfully');
    }

    public function destroy(ExamList $exam)
    {
        $exam->delete();
        return redirect()->route('teachers.exams.index')->with('success', 'Exam deleted successfully');
    }
}
