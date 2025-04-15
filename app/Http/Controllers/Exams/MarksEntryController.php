<?php

namespace App\Http\Controllers\Exams;

use App\Models\Student;
use App\Models\Subject;
use App\Models\ExamList;
use App\Models\ClassModel;
use App\Models\MarksEntry;
use App\Models\ManageClass;
use App\Models\AdmitStudent;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MarksEntryController extends Controller
{
    public function index()
    {
        $classes = ManageClass::all();
        $exams = ExamList::all();
        $subjects = Subject::all();

        return view('exams.marks_entry', compact('classes', 'exams', 'subjects'));
    }

    public function search(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:manage_classes,id',
            'exam_id' => 'required|exists:exam_lists,id',
            'subject_id' => 'required|exists:subjects,id',
        ]);

        $classId = $request->class_id;
        $examId = $request->exam_id;
        $subjectId = $request->subject_id;

        $students = AdmitStudent::where('class_id', $classId)->get();

        // Eager load student, exam, and subject relationships to avoid null errors
        $marksData = MarksEntry::with(['student', 'exam', 'subject', 'student.manageClass']) // eager load student class
            ->where('exam_id', $examId)
            ->where('subject_id', $subjectId)
            ->whereIn('student_id', $students->pluck('id'))
            ->get()
            ->keyBy('student_id');



        // Fetch classes, exams, and subjects
        $classes = ManageClass::all();
        $exams = ExamList::all();
        $subjects = Subject::where('class_id', $classId)->get();

        return view('exams.marks_entry', compact('classes', 'exams', 'subjects', 'students', 'classId', 'examId', 'subjectId', 'marksData'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:manage_classes,id',
            'exam_id' => 'required|exists:exam_lists,id',
            'subject_id' => 'required|exists:subjects,id',
            'marks' => 'required|array',
        ]);

        // Save marks and calculate grade
        foreach ($request->marks as $mark) {
            $percentage = ($mark['obtained_marks'] / $mark['total_marks']) * 100;

            // Determine Grade
            $grade = "";
            if ($percentage < 40)
                $grade = "F";
            else if ($percentage >= 40 && $percentage < 50)
                $grade = "D";
            else if ($percentage >= 50 && $percentage < 60)
                $grade = "C";
            else if ($percentage >= 60 && $percentage < 70)
                $grade = "B";
            else if ($percentage >= 70 && $percentage < 80)
                $grade = "A";
            else
                $grade = "A+";

            // Insert the data into the database
            MarksEntry::updateOrCreate(
                [
                    'student_id' => $mark['student_id'],
                    'exam_id' => $request->exam_id,
                    'subject_id' => $request->subject_id,
                ],
                [
                    'obtained_marks' => $mark['obtained_marks'],
                    'total_marks' => $mark['total_marks'],
                    'percentage' => $percentage,
                    'grade' => $grade,
                ]
            );
        }

        // Fetch students and their marks data after insertion
        $students = AdmitStudent::where('class_id', $request->class_id)->get();
        $marksData = MarksEntry::where('exam_id', $request->exam_id)
            ->where('subject_id', $request->subject_id)
            ->whereIn('student_id', $students->pluck('id'))
            ->get()
            ->keyBy('student_id');

        // Fetch class, exam, and subject data to re-render the search form
        $classes = ManageClass::all();
        $exams = ExamList::all();
        $subjects = Subject::all();

        // Return the view with the relevant data
        return view('exams.marks_entry', compact('classes', 'exams', 'subjects', 'students', 'marksData'))
            ->with('classId', $request->class_id)
            ->with('examId', $request->exam_id)
            ->with('subjectId', $request->subject_id)
            ->with('success', 'Marks saved successfully.');
    }


    public function getSubjectsByClass($classId)
    {
        $subjects = Subject::where('class_id', $classId)->get();
        return response()->json($subjects);
    }

    // public function update(Request $request, $id)
    // {
    //     $request->validate([
    //         'obtained_marks' => 'required|numeric',
    //         'total_marks' => 'required|numeric',
    //     ]);

    //     // Find the mark entry
    //     $mark = MarksEntry::findOrFail($id);

    //     // Calculate percentage and grade
    //     $percentage = ($request->obtained_marks / $request->total_marks) * 100;
    //     $grade = $this->calculateGrade($percentage); // Use the same grade calculation logic

    //     // Update the mark entry
    //     $mark->update([
    //         'obtained_marks' => $request->obtained_marks,
    //         'total_marks' => $request->total_marks,
    //         'percentage' => $percentage,
    //         'grade' => $grade,
    //     ]);

    //     return redirect()->route('marks_entry.index')->with('success', 'Marks updated successfully.');
    // }

    // public function destroy($id)
    // {
    //     // Find the mark entry by ID and delete it
    //     $mark = MarksEntry::findOrFail($id);
    //     $mark->delete();

    //     return redirect()->route('marks_entry.index')->with('success', 'Mark entry deleted successfully.');
    // }



}
