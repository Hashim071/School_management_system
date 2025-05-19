<?php

namespace App\Http\Controllers\Class;

use App\Http\Controllers\Controller;
use App\Models\ManageClass;
use App\Models\ManageSection;
use App\Models\Teacher;
use Illuminate\Http\Request;

class ManageSectionController extends Controller
{
    public function index()
    {
        $sections = ManageSection::with('manageClass', 'teacher')->paginate(10);
        $classes = ManageClass::all();
        $teachers = Teacher::all();
        return view('class.manage_sections', compact('sections', 'classes', 'teachers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'class_id' => 'required|exists:manage_classes,id',
            'teacher_id' => 'required|exists:teachers,id',
        ]);

        ManageSection::create($request->all());

        return redirect()->route('sections.index')->with('success', 'Section added successfully');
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

        return redirect()->route('sections.index')->with('success', 'Section updated successfully');
    }

    public function destroy($id)
    {
        $section = ManageSection::findOrFail($id);
        $section->delete();

        return redirect()->route('sections.index')->with('success', 'Section deleted successfully');
    }
}
