<?php

namespace App\Http\Controllers\Class;

use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Schedule;
use App\Models\ManageClass;
use App\Models\AdmitStudent;
use Illuminate\Http\Request;
use App\Models\ManageSection;
use App\Models\StudentSchedule;
use App\Http\Controllers\Controller;

class StudentScheduleController extends Controller
{
    public function index(Request $request)
    {
        $classes = ManageClass::all();
        $sections = ManageSection::all();
        $teachers = Teacher::all();

        $query = StudentSchedule::with('student', 'schedule.teacher', 'manageClass', 'manageSection');

        if ($request->has('class_id') && $request->has('section_id')) {
            $query->where('class_id', $request->class_id)
                ->where('section_id', $request->section_id);
        }

        $schedulesData = $query->get();

        // Also fetch students and schedules for dropdowns (optional)
        $students = AdmitStudent::all();
        $schedules = Schedule::with('teacher.staff')->get();

        return view('class.student_schedule', compact('classes', 'sections', 'teachers', 'schedulesData', 'students', 'schedules'));
    }

    public function store(Request $request)
    {
        // Validate the incoming request data
        $request->validate([
            'class_id' => 'required',
            'section_id' => 'required',
            'student_id' => 'required|exists:admit_students,id',
            'schedule_id' => 'required|exists:schedules,id',
        ]);


        // Create the new schedule record
        $studentSchedule = StudentSchedule::create([
            'class_id' => $request->class_id,
            'section_id' => $request->section_id,
            'student_id' => $request->student_id,
            'schedule_id' => $request->schedule_id,
        ]);


        // Fetch the updated schedules based on the selected class and section
        $schedulesData = StudentSchedule::with('schedule.teacher', 'manageClass', 'manageSection')
            ->where('class_id', $request->class_id)
            ->where('section_id', $request->section_id)
            ->get();

        // Return to the view with the updated schedule data
        return redirect()->route('student_schedule.index')->with('success', 'Schedule assigned successfully')
            ->with('schedulesData', $schedulesData);
    }


    public function update(Request $request, $id)
    {
        // Validate the incoming request data
        $request->validate([
            'class_id' => 'required',
            'section_id' => 'required',
            'student_id' => 'required|exists:admit_students,id',
            'schedule_id' => 'required|exists:schedules,id',
        ]);

        // Find and update the schedule record
        $studentSchedule = StudentSchedule::findOrFail($id);
        $studentSchedule->update([
            'class_id' => $request->class_id,
            'section_id' => $request->section_id,
            'student_id' => $request->student_id,
            'schedule_id' => $request->schedule_id,
        ]);

        return redirect()->route('student_schedule.index')
            ->with('success', 'Schedule updated successfully');
    }

    public function getSubjectsByClass($classId)
    {
        $subjects = Subject::where('class_id', $classId)
            ->with('teacher.staff')
            ->get();

        $schedules = Schedule::with(['subject', 'teacher.staff'])
            ->whereHas('subject', function ($q) use ($classId) {
                $q->where('class_id', $classId);
            })
            ->get();

        return response()->json($schedules->map(function ($schedule) {
            return [
                'id' => $schedule->id,
                'display' => $schedule->subject->name . ' - ' . ($schedule->teacher->staff->name ?? 'N/A') . ' - ' . $schedule->timings,
            ];
        }));
    }

    // Get students by class and section
    public function getStudentsByClassSection($classId, $sectionId)
    {
        $students = AdmitStudent::where('class_id', $classId)
            ->where('section_id', $sectionId)
            ->select('id', 'name')
            ->get();

        return response()->json($students);
    }

    public function getSectionsByClass($classId)
    {
        $sections = ManageSection::where('class_id', $classId)
            ->select('id', 'name')
            ->get();

        return response()->json($sections);
    }

    public function getSchedulesByClass($classId)
    {
        $schedules = Schedule::with(['subject', 'teacher.staff'])
            ->where('class_id', $classId)
            ->get();

        // Map schedules to a simple array for the dropdown
        $result = $schedules->map(function ($schedule) {
            return [
                'id' => $schedule->id,
                'display' => $schedule->subject->name . ' - ' . ($schedule->teacher->staff->name ?? 'N/A') . ' - ' . $schedule->timings,
            ];
        });

        return response()->json($result);
    }

    public function getSchedules($studentId)
    {
        $schedules = StudentSchedule::with([
            'schedule.teacher.staff',
            'schedule.subject',
            'manageClass',
            'student'
        ])->where('student_id', $studentId)->get();

        $response = $schedules->map(function ($item) {
            return [
                'student_name' => $item->student->name ?? 'N/A',
                'teacher_name' => $item->schedule->teacher->staff->name ?? 'N/A',
                'class_name' => $item->manageClass->name ?? 'N/A',
                'subject_name' => $item->schedule->subject->name ?? 'N/A',
                'room_no' => $item->manageClass->numeric_name ?? 'N/A',  // Add this line
                'timings' => $item->schedule->timings ?? 'N/A',
                'day' => $item->schedule->day ?? 'N/A',
            ];
        });

        return response()->json($response);
    }

    public function destroy($id)
    {
        $schedule = StudentSchedule::findOrFail($id);
        $schedule->delete();

        return redirect()->route('student_schedule.index')->with('success', 'Schedule deleted successfully');
    }
}
