<?php

namespace App\Http\Controllers\Teacher\Class;

use App\Models\Assignment;
use App\Models\Schedule;
use App\Models\ManageSection;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TeacherAssignmentController extends Controller
{
    public function index()
    {
        // Get logged-in teacher
        $teacher = Auth::user()->teacher;

        if (!$teacher) {
            return redirect()->back()->with('error', 'Teacher record not found.');
        }

        // Teacher ke schedules fetch karo (uske classes aur subjects ke liye)
        $schedules = Schedule::where('teacher_id', $teacher->id)
            ->with(['manageClass', 'subject'])
            ->get();

        // Assignments fetch karo inhi schedules ke basis pe
        $assignments = Assignment::with(['schedule.manageClass', 'schedule.subject', 'section'])
            ->whereIn('schedule_id', $schedules->pluck('id'))
            ->latest()
            ->get();

        // Sections in classes
        $sections = ManageSection::whereIn('class_id', $schedules->pluck('class_id'))->get();

        return view('teachers.class.assignment', compact('assignments', 'schedules', 'sections'));
    }

    public function store(Request $request)
    {
        $teacher = Auth::user()->teacher;

        if (!$teacher) {
            return redirect()->back()->with('error', 'Teacher record not found.');
        }

        // Teacher ke schedules fetch karo
        $schedules = Schedule::where('teacher_id', $teacher->id)->pluck('id');

        $request->validate([
            'title' => 'required|string|max:255',
            'schedule_id' => 'required|in:' . $schedules->implode(','), // teacher ke schedules hi valid
            'section_id' => 'required|exists:manage_sections,id',
            'assignment_date' => 'required|date',
            'submission_date' => 'required|date|after_or_equal:assignment_date',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:2048',
        ]);

        $data = $request->except('file');

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('assignments', $fileName, 'public');
            $data['file'] = $fileName;
        }

        Assignment::create($data);

        return redirect()->route('teacher.assignments.index')->with('success', 'Assignment added successfully.');
    }

    public function update(Request $request, $id)
    {
        $assignment = Assignment::findOrFail($id);

        $teacher = Auth::user()->teacher;
        $schedules = Schedule::where('teacher_id', $teacher->id)->pluck('id');

        $request->validate([
            'title' => 'required|string|max:255',
            'schedule_id' => 'required|in:' . $schedules->implode(','),
            'section_id' => 'required|exists:manage_sections,id',
            'assignment_date' => 'required|date',
            'submission_date' => 'required|date|after_or_equal:assignment_date',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:2048',
        ]);

        $data = $request->except('file');

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('assignments', $fileName, 'public');

            if ($assignment->file) {
                Storage::disk('public')->delete('assignments/' . $assignment->file);
            }

            $data['file'] = $fileName;
        }

        $assignment->update($data);

        return redirect()->route('teacher.assignments.index')->with('success', 'Assignment updated successfully.');
    }

    public function destroy($id)
    {
        $assignment = Assignment::findOrFail($id);

        if ($assignment->file) {
            Storage::disk('public')->delete('assignments/' . $assignment->file);
        }

        $assignment->delete();

        return redirect()->route('teacher.assignments.index')->with('success', 'Assignment deleted successfully.');
    }
}
