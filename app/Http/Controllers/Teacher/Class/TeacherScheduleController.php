<?php

namespace App\Http\Controllers\Teacher\Class;
use App\Models\Subject;

use App\Models\Teacher;
use App\Models\Schedule;
use App\Models\ManageClass;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class TeacherScheduleController extends Controller
{
    public function index()
    {
        $teacherId = optional(Auth::user()->teacher)->id; // Will return null if teacher is not set

        if (!$teacherId) {
            return redirect()->route('home')->with('error', 'No teacher associated with this account.');
        }

        $schedules = Schedule::with('teacher', 'manageClass', 'subject')
            ->where('teacher_id', $teacherId)
            ->paginate(10);

        $teachers = Teacher::with('staff')->get();
        $classes = ManageClass::all();
        $subjects = Subject::all();

        return view('teachers.class.schedule', compact('schedules', 'teachers', 'classes', 'subjects'));
    }

    public function getScheduleByTeacher($teacherId)
    {
        // Fetch schedules for the logged-in teacher only
        if ($teacherId != Auth::user()->teacher->id) {
            return response()->json(['error' => 'Unauthorized'], 403);  // Return error if teacher doesn't match
        }

        $schedules = Schedule::where('teacher_id', $teacherId)
            ->with(['teacher.staff', 'manageClass', 'subject'])
            ->get();

        if ($schedules->isEmpty()) {
            return response()->json(['error' => 'No schedules found for this teacher.'], 404);
        }

        // Map the schedule data to return a structured response
        return response()->json($schedules->map(function ($schedule) {
            return [
                'teacher_name' => $schedule->teacher->staff->name ?? 'Unnamed',
                'class_name' => $schedule->manageClass->name,
                'subject_name' => $schedule->subject->name,
                'timings' => $schedule->timings,
                'day' => $schedule->day,
            ];
        }));
    }

}
