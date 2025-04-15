<?php


namespace App\Http\Controllers\Subject;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\ManageClass;
use App\Models\Teacher;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    /**
     * Display a listing of the subjects.
     */
    public function index()
    {
        $subjects = Subject::with(['manageClass', 'teacher.staff'])->paginate(10);
        $classes = ManageClass::all();
        $teachers = Teacher::with('staff')->get();
        return view('subjects.subject', compact('subjects', 'classes', 'teachers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'class_id' => 'required|exists:manage_classes,id',
            'teacher_id' => 'nullable|exists:teachers,id',
        ]);

        Subject::create($request->all());

        return redirect()->route('subjects.index')->with('success', 'Subject added successfully');
    }

    public function update(Request $request, Subject $subject)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'class_id' => 'required|exists:manage_classes,id',
            'teacher_id' => 'nullable|exists:teachers,id',
        ]);

        $subject->update($request->all());

        return redirect()->route('subjects.index')->with('success', 'Subject updated successfully');
    }


    public function getSubjectsByClass($classId)
    {
        $subjects = Subject::where('class_id', $classId)->select('id', 'name')->get();

        return response()->json($subjects);
    }

    /**
     * Remove the specified subject from storage.
     */
    public function destroy(Subject $subject)
    {
        $subject->delete();

        return redirect()->route('subjects.index')->with('success', 'Subject deleted successfully');
    }
}
