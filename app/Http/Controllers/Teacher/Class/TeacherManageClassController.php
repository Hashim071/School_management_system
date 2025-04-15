<?php

namespace App\Http\Controllers\Teacher\Class;

use App\Models\Teacher;
use App\Models\ManageClass;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TeacherManageClassController extends Controller
{
    public function index()
{
    // Fetch classes and teachers
    $classes = ManageClass::with('teacher')->paginate(10); // Paginate and load teacher information
    $teachers = Teacher::all(); // Get all teachers for the dropdown
    return view('teachers.class.manage_classes', compact('classes', 'teachers')); // Pass both to the view
}


    // Store a newly created class
    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'numeric_name' => 'required|integer',
        'teacher_id' => 'required|exists:teachers,id', // Validate that teacher exists
    ]);

    $class = ManageClass::create($request->all());

    // Debugging: Check if data is inserted
    \Log::info('New class added:', $class->toArray());

    return redirect()->route('teachers.classes.index')->with('success', 'Class added successfully');
}


    // Update an existing class
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'numeric_name' => 'required|integer',
            'teacher_id' => 'required|exists:teachers,id',
        ]);

        $class = ManageClass::findOrFail($id);
        $class->update($request->all());

        return redirect()->route('teachers.classes.index')->with('success', 'Class updated successfully');
    }

    // Delete a class
    public function destroy($id)
    {
        $class = ManageClass::findOrFail($id);
        $class->delete();

        return redirect()->route('teachers.classes.index')->with('success', 'Class deleted successfully');
    }
}
