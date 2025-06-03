<?php

namespace App\Http\Controllers\Teacher\Class;

use App\Models\Teacher;
use App\Models\ManageClass;
use Illuminate\Http\Request;
use App\Models\ManageSection;
use App\Http\Controllers\Controller;

class TeacherManageSectionController extends Controller
{
    public function index()
    {
        $sections = ManageSection::with('manageClass', 'teacher')->paginate(10);
        $classes = ManageClass::all();
        $teachers = Teacher::all();
        return view('teachers.class.manage_sections', compact('sections', 'classes', 'teachers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'class_id' => 'required|exists:manage_classes,id',
            'teacher_id' => 'required|exists:teachers,id',
        ]);

        ManageSection::create($request->all());

        return redirect()->route('teachers.sections.index')->with('success', 'Section added successfully');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'class_id' => 'required|exists:manage_classes,id',
            'teacher_id' => 'required|exists:teachers,id',
        ]);

        $section = ManageSection::findOrFail($id);
        $section->update($request->all());

        return redirect()->route('teachers.sections.index')->with('success', 'Section updated successfully');
    }

    public function destroy($id)
    {
        $section = ManageSection::findOrFail($id);
        $section->delete();

        return redirect()->route('teachers.sections.index')->with('success', 'Section deleted successfully');
    }
}
