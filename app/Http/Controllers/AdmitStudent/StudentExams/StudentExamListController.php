<?php

namespace App\Http\Controllers\AdmitStudent\StudentExams;

use App\Models\ExamList;
use Illuminate\Http\Request;
use App\Models\AcademicSession;
use App\Http\Controllers\Controller;

class StudentExamListController extends Controller
{
    public function index()
    {
        // Retrieve exams with their academic session
        $exams = ExamList::with('academicSession')->paginate(10);

        // Retrieve all academic sessions (academic years)
        $academicYears = AcademicSession::all();

        return view('admitstudents.exams.exam_list', compact('exams', 'academicYears'));
    }

}
