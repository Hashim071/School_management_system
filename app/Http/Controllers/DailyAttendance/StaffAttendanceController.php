<?php

namespace App\Http\Controllers\DailyAttendance;

use App\Models\Staff;
use Illuminate\Http\Request;
use App\Models\StaffAttendance;
use App\Http\Controllers\Controller;

class StaffAttendanceController extends Controller
{
    public function index()
    {
        // Return the view with staff type selection and date input
        return view('dailyattendance.staff_attendance');
    }

    public function search(Request $request)
    {
        $request->validate([
            'staff_type' => 'required|in:teacher,accountant',
            'date' => 'required|date',
        ]);

        $date = $request->date;
        $staffType = $request->staff_type;

        $staff = Staff::where('staff_type', $staffType)->get();

        $attendance = StaffAttendance::whereIn('staff_id', $staff->pluck('id'))
            ->where('date', $date)
            ->get();

        $attendanceStatus = $attendance->pluck('status', 'staff_id');

        // Return the data to the view
        return view('dailyattendance.staff_attendance', compact('attendance', 'staff', 'attendanceStatus', 'staffType', 'date'));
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
            StaffAttendance::updateOrCreate(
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
        return redirect()->route('staff_attendance.search', [
            'date' => $request->date,
            'staff_type' => $request->staff_type,
        ])->with('success', 'Attendance updated successfully.');
    }

    public function allAttendance(Request $request)
    {
        $staffType = $request->input('staff_type', null);
        $staffTypes = ['teacher', 'accountant'];

        $query = StaffAttendance::with(['staff']);

        if ($staffType && in_array($staffType, $staffTypes)) {
            $staffIds = Staff::where('staff_type', $staffType)->pluck('id');
            $query->whereIn('staff_id', $staffIds);
        }

        $allAttendanceRecords = $query->orderBy('date', 'desc')->paginate(30);

        // For filtering dropdown
        return view('dailyattendance.staff_attendance', compact('allAttendanceRecords', 'staffType'));
    }



}
