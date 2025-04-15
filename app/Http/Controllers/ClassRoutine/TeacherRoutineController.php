<?php

namespace App\Http\Controllers\ClassRoutine;

use App\Http\Controllers\Controller;
use App\Models\TeacherRoutine;
use App\Models\ManageClass;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherRoutineController extends Controller
{
    public function index()
    {
        $classes = ManageClass::all();
        $subjects = Subject::all();
        $teachers = Teacher::all();
        return view('classroutine.teacher_routine', compact('classes', 'subjects', 'teachers'));
    }

    public function search(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:manage_classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
        ]);

        $classId = $request->class_id;
        $subjectId = $request->subject_id;
        $teacherId = $request->teacher_id;

        $routines = TeacherRoutine::where('class_id', $classId)
            ->where('subject_id', $subjectId)
            ->where('teacher_id', $teacherId)
            ->get();

        $classes = ManageClass::all();
        $subjects = Subject::all();
        $teachers = Teacher::all();

        return view('classroutine.teacher_routine', compact('classes', 'subjects', 'teachers', 'routines', 'classId', 'subjectId', 'teacherId'));
    }
}
