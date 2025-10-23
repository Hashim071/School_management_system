<?php

namespace App\Http\Controllers\Teacher\Class;

use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TeacherSubmissionController extends Controller
{
    public function index()
    {
        // Get the authenticated teacher
        $teacher = auth()->user()->teacher;

        // Check if teacher record exists
        if (!$teacher) {
            return redirect()->back()->with('error', 'Teacher record not found.');
        }

        // Get the classes assigned to the teacher
        $assignedClasses = $teacher->classes;

        $submissions = Submission::with('assignment.manageClass', 'assignment.section', 'assignment.subject')
            ->whereHas('assignment', function ($query) use ($assignedClasses) {
                $query->whereIn('class_id', $assignedClasses->pluck('id'));
            })
            ->latest()
            ->get();



        // Fetch other necessary data
        $assignments = Assignment::with('manageClass', 'section', 'subject')->get();

        // Return the view with the filtered submissions
        return view('teachers.class.submission', compact('submissions', 'assignments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'assignment_id' => 'required|exists:assignments,id',
            'submitted_by' => 'required|string|max:255',
            'submitted_at' => 'required|date',
            'file' => 'nullable|mimes:pdf,doc,docx,jpg,png',
        ]);

        $fileName = null;
        if ($request->hasFile('file')) {
            $fileName = time() . '_' . $request->file('file')->getClientOriginalName();
            $request->file('file')->storeAs('public/uploads/submissions', $fileName);
        }

        Submission::create([
            'assignment_id' => $request->assignment_id,
            'submitted_by' => $request->submitted_by,
            'submitted_at' => $request->submitted_at,
            'file' => $fileName,
        ]);

        return redirect()->route('teacher.submission.index')->with('success', 'Submission added successfully.');
    }

    public function update(Request $request, $id)
    {
        $submission = Submission::findOrFail($id);

        $request->validate([
            'assignment_id' => 'required|exists:assignments,id',
            'submitted_by' => 'required|string|max:255',
            'submitted_at' => 'required|date',
            'file' => 'nullable|mimes:pdf,doc,docx,jpg,png',
        ]);

        $fileName = $submission->file;
        if ($request->hasFile('file')) {
            if ($fileName && Storage::exists('public/uploads/submissions/' . $fileName)) {
                Storage::delete('public/uploads/submissions/' . $fileName);
            }
            $fileName = time() . '_' . $request->file('file')->getClientOriginalName();
            $request->file('file')->storeAs('public/uploads/submissions', $fileName);
        }

        $submission->update([
            'assignment_id' => $request->assignment_id,
            'submitted_by' => $request->submitted_by,
            'submitted_at' => $request->submitted_at,
            'file' => $fileName,
        ]);

        return redirect()->route('teacher.submission.index')->with('success', 'Submission updated successfully.');
    }

    public function download($filename): StreamedResponse
    {
        $path = 'public/uploads/submissions/' . $filename;

        if (!Storage::exists($path)) {
            abort(404, 'File not found.');
        }

        return Storage::download($path);
    }

    public function destroy($id)
    {
        $submission = Submission::findOrFail($id);

        if ($submission->file && Storage::exists('public/uploads/submissions/' . $submission->file)) {
            Storage::delete('public/uploads/submissions/' . $submission->file);
        }

        $submission->delete();

        return redirect()->route('teacher.submission.index')->with('success', 'Submission deleted successfully.');
    }
}
