<?php

namespace App\Http\Controllers\Class;

use App\Models\Assignment;
use App\Models\ManageClass;
use App\Models\ManageSection;
use App\Models\Subject;
use App\Models\Schedule;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class AssignmentController extends Controller
{
    public function index()
    {
        // admin can see all assignments with related class, subject and section
        $assignments = Assignment::with(['schedule.class', 'schedule.subject', 'section'])
            ->latest()
            ->get();

        $classes   = ManageClass::all();
        $sections  = ManageSection::all();
        $subjects  = Subject::all();
        $schedules = Schedule::with(['class', 'subject'])->get();

        return view('class.assignment', compact('assignments', 'classes', 'sections', 'subjects', 'schedules'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'            => 'required|string|max:255',
            'schedule_id'      => 'required|exists:schedules,id',
            'section_id'       => 'required|exists:manage_sections,id',
            'assignment_date'  => 'required|date',
            'submission_date'  => 'required|date|after_or_equal:assignment_date',
            'status'           => 'required|in:Active,Inactive',
            'file'             => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:2048',
        ]);

        $data = $request->except('file');

        if ($request->hasFile('file')) {
            $file     = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('assignments', $fileName, 'public');
            $data['file'] = $fileName;
        }

        Assignment::create($data);

        return redirect()->route('assignments.index')->with('success', 'Assignment added successfully.');
    }

    public function update(Request $request, $id)
    {
        $assignment = Assignment::findOrFail($id);

        $request->validate([
            'title'            => 'required|string|max:255',
            'schedule_id'      => 'required|exists:schedules,id',
            'section_id'       => 'required|exists:manage_sections,id',
            'assignment_date'  => 'required|date',
            'submission_date'  => 'required|date|after_or_equal:assignment_date',
            'status'           => 'required|in:Active,Inactive',
            'file'             => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:2048',
        ]);

        $data = $request->except('file');

        if ($request->hasFile('file')) {
            $file     = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('assignments', $fileName, 'public');

            if ($assignment->file) {
                Storage::disk('public')->delete('assignments/' . $assignment->file);
            }

            $data['file'] = $fileName;
        }

        $assignment->update($data);

        return redirect()->route('assignments.index')->with('success', 'Assignment updated successfully.');
    }
    // public function getSections($class_id)
    // {
    //     $sections = ManageSection::where('class_id', $class_id)->get();
    //     return response()->json($sections);
    // }

    // public function getSubjects($class_id)
    // {
    //     $subjects = Subject::where('class_id', $class_id)->get();
    //     return response()->json($subjects);
    // }



    public function destroy($id)
    {
        $assignment = Assignment::findOrFail($id);

        if ($assignment->file) {
            Storage::disk('public')->delete('assignments/' . $assignment->file);
        }

        $assignment->delete();

        return redirect()->route('assignments.index')->with('success', 'Assignment deleted successfully.');
    }
}
