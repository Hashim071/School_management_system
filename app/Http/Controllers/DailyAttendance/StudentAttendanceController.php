<?php

namespace App\Http\Controllers\DailyAttendance;

use App\Http\Controllers\Controller;
use App\Models\StudentAttendance;
use App\Models\AdmitStudent;
use App\Models\ManageClass;
use Illuminate\Http\Request;

class StudentAttendanceController extends Controller
{
    public function index()
    {
        $classes = ManageClass::all();
        return view('dailyattendance.student_attendance', compact('classes'))->with('classId', null);
    }

    public function search(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'class_id' => 'required|exists:manage_classes,id',
        ]);

        $date = $request->date;
        $classId = $request->class_id;

        $classes = ManageClass::all();
        $students = AdmitStudent::where('class_id', $classId)->get();

        $attendance = StudentAttendance::where('class_id', $classId)
            ->where('date', $date)
            ->get();

        $attendanceStatus = $attendance->pluck('status', 'student_id');

        return view('dailyattendance.student_attendance', compact('students', 'attendanceStatus', 'date', 'classId', 'classes', 'attendance'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'attendance' => 'required|array',
            'attendance.*.student_id' => 'required|exists:admit_students,id',
            'attendance.*.status' => 'required|in:present,late,absent',
            'class_id' => 'required|exists:manage_classes,id',
            'date' => 'required|date'
        ]);

        foreach ($request->attendance as $att) {
            // Fetch the student record to get additional fields like email, phone, and roll_no
            $student = AdmitStudent::find($att['student_id']);

            // Insert or update attendance
            $attendance = StudentAttendance::updateOrCreate(
                [
                    'student_id' => $att['student_id'],
                    'class_id' => $request->class_id,
                    'date' => $request->date
                ],
                [
                    'status' => $att['status'],
                    'email' => $student->email,
                    'phone_number' => $student->phone_number,
                    'roll_no' => $student->roll_no
                ]
            );

            \Log::info('Attendance saved', ['attendance' => $attendance]);
        }

        return redirect()->route('student_attendance.search', [
            'date' => $request->date,
            'class_id' => $request->class_id
        ])->with('success', 'Attendance recorded successfully.');
    }

    public function allAttendance(Request $request)
    {
        $classId = $request->input('class_id', null);
        $classes = ManageClass::all();

        $query = StudentAttendance::with(['student', 'class'])->orderBy('date', 'desc');

        if ($classId) {
            $query->where('class_id', $classId);
        }

        $allAttendanceRecords = $query->paginate(30);

        return view('dailyattendance.student_attendance', compact('allAttendanceRecords', 'classes', 'classId'));
    }

}
