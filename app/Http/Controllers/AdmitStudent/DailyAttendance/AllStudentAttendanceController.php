<?php

namespace App\Http\Controllers\AdmitStudent\DailyAttendance;

use App\Models\AdmitStudent;
use App\Models\StudentAttendance;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AllStudentAttendanceController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $student = AdmitStudent::where('user_id', $user->id)->first();

        if (!$student) {
            return redirect()->back()->with('error', 'Student record not found.');
        }

        $date = $request->get('date');
        $subjectId = $request->get('subject_id'); // 👈 new filter

        // Attendance query with relations
        $attendanceQuery = StudentAttendance::with(['schedule.class', 'schedule.subject'])
            ->where('student_id', $student->id);

        if ($date) {
            $attendanceQuery->where('date', $date);
        }

        if ($subjectId) {
            $attendanceQuery->whereHas('schedule', function ($q) use ($subjectId) {
                $q->where('subject_id', $subjectId);
            });
        }

        $attendance = $attendanceQuery->orderBy('date', 'desc')->get();

        // 👇 Subjects list fetch (sirf woh jo student ke schedules me hain)
        $subjects = \App\Models\Schedule::whereHas('class', function ($q) use ($student) {
            $q->where('id', $student->class_id);
        })
            ->with('subject')
            ->get()
            ->pluck('subject')
            ->unique('id');

        return view('admitstudents.dailyattendance.student_attendance', compact(
            'student',
            'attendance',
            'date',
            'subjects',
            'subjectId'
        ));
    }
}
