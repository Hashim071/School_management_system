<?php

namespace App\Http\Controllers\DailyAttendance;

use App\Models\Staff;
use Illuminate\Http\Request;
use App\Models\TeacherAttendance;
use App\Http\Controllers\Controller;

class TeacherAttendanceController extends Controller
{
    public function index()
    {
        // Return the view with staff type selection and date input
        return view('dailyattendance.teacher_attendance');
    }

    public function search(Request $request)
    {
        $request->validate([
            'staff_type' => 'required|in:teacher,accountant', // Ensure valid staff_type
            'date' => 'required|date',
        ]);

        $date = $request->date;
        $staffType = $request->staff_type; // Teacher or Accountant

        // Fetch staff members based on the selected staff type (teacher or accountant)
        $staff = Staff::where('staff_type', $staffType)->get();  // Filter by staff type

        // Fetch attendance for the selected staff and date (past or future)
        $attendance = TeacherAttendance::whereIn('staff_id', $staff->pluck('id'))
            ->where('date', $date)
            ->get();

        // Fetch the attendance status for the selected staff
        $attendanceStatus = $attendance->pluck('status', 'staff_id');

        // Return the data to the view
        return view('dailyattendance.teacher_attendance', compact('attendance', 'staff', 'attendanceStatus', 'staffType', 'date'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'attendance' => 'required|array',
            'attendance.*.staff_id' => 'required|exists:staff,id',
            'attendance.*.status' => 'required|in:present,absent',
            'date' => 'required|date',
            'staff_type' => 'required|in:teacher,accountant',
        ]);

        // Update or create attendance records
        foreach ($request->attendance as $att) {
            TeacherAttendance::updateOrCreate(
                [
                    'staff_id' => $att['staff_id'],
                    'date' => $request->date,
                ],
                [
                    'status' => $att['status'],
                ]
            );
        }

        // After saving, redirect with a success message
        return redirect()->route('teacher_attendance.search', [
            'date' => $request->date,
            'staff_type' => $request->staff_type,
        ])->with('success', 'Attendance updated successfully.');
    }
}
