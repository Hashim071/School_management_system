<?php

namespace App\Http\Controllers\AdmitStudent\Class;

use App\Models\Subject;
use App\Models\Assignment;
use App\Models\ManageClass;
use Illuminate\Http\Request;
use App\Models\ManageSection;
use App\Http\Controllers\Controller;

class AllAssignmentController extends Controller
{
    public function index()
    {
        $student = auth()->user()->admitStudent;

        if (!$student) {
            return redirect()->back()->with('error', 'Student record not found.');
        }

        $assignments = Assignment::with(['schedule.manageClass', 'section', 'subject'])
            ->whereHas('schedule', function ($q) use ($student) {
                $q->where('class_id', $student->class_id);
            })
            ->latest()
            ->get();


        $classes = ManageClass::all();
        $sections = ManageSection::all();
        $subjects = Subject::all();

        return view('admitstudents.class.assignment', compact('assignments', 'classes', 'sections', 'subjects'));
    }
}
