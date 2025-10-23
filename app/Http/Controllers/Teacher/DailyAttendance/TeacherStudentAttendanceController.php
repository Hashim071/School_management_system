<?php

namespace App\Http\Controllers\Teacher\DailyAttendance;

use App\Models\Schedule;
use App\Models\AdmitStudent;
use Illuminate\Http\Request;
use App\Models\StudentAttendance;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

class TeacherStudentAttendanceController extends Controller
{
    public function index()
    {
        $staff = Auth::user()->staff;

        if (!$staff) {
            return back()->with('error', 'Staff record not found for this teacher.');
        }

        // Sirf teacher ke schedules
        $schedules = Schedule::with(['class', 'subject'])
            ->where('teacher_id', $staff->id)
            ->get();

        return view('teachers.dailyattendance.student_attendance', [
            'schedules'        => $schedules,
            'classId'          => null,
            'date'             => null,
            'students'         => collect(),
            'attendanceStatus' => [],
        ]);
    }

    public function search(Request $request)
    {
        $request->validate([
            'date'     => 'required|date',
            'class_id' => 'required|exists:manage_classes,id',
        ]);

        $staff = Auth::user()->staff;

        if (!$staff) {
            return back()->with('error', 'Staff record not found for this teacher.');
        }

        // Teacher ke schedule find karo
        $selectedSchedule = Schedule::where('teacher_id', $staff->id)
            ->where('class_id', $request->class_id)
            ->first();

        if (!$selectedSchedule) {
            return back()->with('error', 'Schedule not found for this class.');
        }

        $date    = $request->date;
        $classId = $request->class_id;

        $schedules = Schedule::with(['class', 'subject'])
            ->where('teacher_id', $staff->id)
            ->get();

        $students = AdmitStudent::where('class_id', $classId)->get();

        $attendance = StudentAttendance::whereIn('student_id', $students->pluck('id'))
            ->where('date', $date)
            ->get();

        $attendanceStatus = $attendance->pluck('status', 'student_id');

        return view('teachers.dailyattendance.student_attendance', compact(
            'students',
            'attendanceStatus',
            'date',
            'classId',
            'schedules',
            'attendance',
            'selectedSchedule'   // ✅ yahan se blade me available ho jayega
        ));
    }


    public function store(Request $request)
    {
        $request->validate([
            'attendance'               => 'required|array',
            'attendance.*.student_id'  => 'required|exists:admit_students,id',
            'attendance.*.status'      => 'required|in:present,absent',
            'date'                     => 'required|date'
        ]);

        foreach ($request->attendance as $att) {
            $student = AdmitStudent::find($att['student_id']);

            $attendance = StudentAttendance::updateOrCreate(
                [
                    'student_id' => $att['student_id'],
                    'schedule_id' => $request->schedule_id,
                    'date'       => $request->date
                ],
                [
                    'status'       => $att['status'],
                    'email'        => $student->email,
                    'phone_number' => $student->phone_number,
                    'roll_no'      => $student->roll_no
                ]
            );

            Log::info('Attendance saved', ['attendance' => $attendance]);
        }

        return redirect()->route('teachers.student_attendance.search', [
            'date'     => $request->date,
            'class_id' => $request->class_id
        ])->with('success', 'Attendance recorded successfully.');
    }
}
