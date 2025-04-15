<?php

namespace App\Http\Controllers\Cards;

use App\Http\Controllers\Controller;
use App\Models\AdmitStudent;
use App\Models\StudentCard;
use App\Models\ManageClass;
use Illuminate\Http\Request;

class StudentCardController extends Controller
{
    public function index()
    {
        // Fetch classes to show in dropdown
        $classes = ManageClass::all();

        return view('cards.student_card', compact('classes'));
    }

    public function fetchByClass(Request $request)
    {
        // Fetch students by class_id
        $classId = $request->input('class_id');

        $students = AdmitStudent::with(['manageClass', 'manageSection'])
            ->where('class_id', $classId)
            ->get();

        return response()->json($students);
    }
    public function fetchSections(Request $request)
{
    $request->validate([
        'class_id' => 'required|exists:manage_classes,id',
    ]);

    return \App\Models\ManageSection::where('class_id', $request->class_id)->get();
}


    public function generate(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:admit_students,id',
        ]);

        // Get student with relations
        $student = AdmitStudent::with(['manageClass', 'manageSection'])->findOrFail($request->student_id);

        // Create student card
        $card = StudentCard::create([
            'student_id' => $student->id,
            'class_id' => $student->class_id,
            'section_id' => $student->section_id,
            'card_number' => 'ID-' . strtoupper(uniqid('SC-', true)),
            'issued_date' => now(),
        ]);

        // Return view with card preview
        return view('cards.student_card', [
            'student' => $student,
            'card' => $card,
            'generated' => true,
            'classes' => ManageClass::all(), // Needed to preserve dropdowns
        ]);
    }
}
