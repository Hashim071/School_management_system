<?php

namespace App\Http\Controllers\Teacher\Exams;

use App\Models\Subject;
use App\Models\ExamList;
use App\Models\ManageClass;
use App\Models\ExamSchedule;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TeacherExamScheduleController extends Controller
{
    public function index()
    {
        // Fetching all exam schedules with related data
        $exams = ExamList::all();
        $classes = ManageClass::all();
        $subjects = Subject::all();
        $examSchedules = ExamSchedule::with(['exam', 'class', 'subject'])->get(); // Get all exam schedules with relationships

        return view('teachers.exams.exam_schedule', compact('exams', 'classes', 'subjects', 'examSchedules'));
    }

    public function store(Request $request)
    {
        // Validate the request data
        $request->validate([
            'exam_id' => 'required|exists:exam_lists,id',
            'class_id' => 'required|exists:manage_classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'exam_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
            'room_no' => 'required|string|max:255',
        ]);

        // Create the new exam schedule
        ExamSchedule::create($request->all());

        return redirect()->route('teachers.exam.schedule.index')->with('success', 'Exam Schedule added successfully');
    }

    public function update(Request $request, $id)
    {
        // Validate input
        $validated = $request->validate([
            'exam_id' => 'required|exists:exam_lists,id',
            'class_id' => 'required|exists:manage_classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'exam_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room_no' => 'required|string|max:255',
        ]);

        // Fetch the schedule
        $examSchedule = ExamSchedule::findOrFail($id);

        // Update the schedule
        $examSchedule->update($validated);

        // Redirect with success message
        return redirect()->route('teachers.exam.schedule.index')->with('success', 'Exam Schedule updated successfully');
    }
    public function destroy($id)
    {
        // Find and delete the exam schedule by ID
        $examSchedule = ExamSchedule::findOrFail($id);
        $examSchedule->delete();

        return redirect()->route('teachers.exam.schedule.index')->with('success', 'Exam Schedule deleted successfully');
    }
}
