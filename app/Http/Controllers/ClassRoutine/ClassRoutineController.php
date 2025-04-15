<?php

// app/Http/Controllers/ClassRoutine/ClassRoutineController.php
namespace App\Http\Controllers\ClassRoutine;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ClassRoutine;
use App\Models\ManageClass;
use App\Models\Subject;

class ClassRoutineController extends Controller
{
    public function index()
    {
        $routines = ClassRoutine::with(['manageClass', 'subject'])->paginate(10);
        $classes = ManageClass::all(); // Fetch all classes
        $subjects = Subject::all(); // Fetch all subjects
        return view('classroutine.class_routine', compact('routines', 'classes', 'subjects'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:manage_classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'day' => 'required|string',
            'starting_time' => 'required',
            'ending_time' => 'required',
        ]);

        ClassRoutine::create($request->all());
        return redirect()->route('classroutine.index')->with('success', 'Class Routine added successfully');
    }

    public function update(Request $request, ClassRoutine $classroutine)
    {
        $request->validate([
            'class_id' => 'required|exists:manage_classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'day' => 'required|string',
            'starting_time' => 'required',
            'ending_time' => 'required',
        ]);

        $classroutine->update($request->all());
        return redirect()->route('classroutine.index')->with('success', 'Class Routine updated successfully');
    }

    public function destroy(ClassRoutine $classroutine)
    {
        $classroutine->delete();
        return redirect()->route('classroutine.index')->with('success', 'Class Routine deleted successfully');
    }
}
