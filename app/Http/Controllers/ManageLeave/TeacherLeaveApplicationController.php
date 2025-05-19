<?php

namespace App\Http\Controllers\ManageLeave;

use App\Models\Staff;
use App\Models\LeaveType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\TeacherLeaveApplication;

class TeacherLeaveApplicationController extends Controller
{
    public function index()
    {
        $leaveRequests = TeacherLeaveApplication::with(['staff', 'leaveType'])->get();
        $leaveTypes = LeaveType::all(); // Fetch all leave types

        return view('manageleave.teacher_leave', compact('leaveRequests', 'leaveTypes')); // Pass 'leaveTypes' to the view
    }


    public function fetchStaffByType($type)
    {
        $staff = Staff::where('staff_type', $type)->get();

        return response()->json(['staff' => $staff]);
    }

    public function fetchLeaveTypesByStaffType($type)
    {
        $leaveTypes = LeaveType::whereHas('staff', function ($query) use ($type) {
            $query->where('staff_type', $type);
        })->get();

        return response()->json(['leaveTypes' => $leaveTypes]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'staff_type' => 'required',
            'applicant_id' => 'required',
            'leave_type_id' => 'required',
            'leave_from' => 'required|date',
            'leave_to' => 'required|date',
            'leave_reason' => 'required|string',
        ]);

        // Get the staff ID based on the selected applicant
        $staffId = $request->applicant_id; // The ID of the selected applicant

        // Create the leave request with the staff_id
        TeacherLeaveApplication::create([
            'staff_id' => $staffId, // Make sure to pass the staff ID here
            'leave_type_id' => $request->leave_type_id,
            'leave_from' => $request->leave_from,
            'leave_to' => $request->leave_to,
            'leave_reason' => $request->leave_reason,
        ]);

        return redirect()->route('teacher-leave.index')->with('success', 'Leave Request Submitted Successfully.');
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'staff_type' => 'required',
            'applicant_id' => 'required',
            'leave_type_id' => 'required',
            'leave_from' => 'required|date',
            'leave_to' => 'required|date',
            'leave_reason' => 'required|string',
        ]);

        $leaveRequest = TeacherLeaveApplication::findOrFail($id);
        $leaveRequest->update($request->all());

        return redirect()->route('teacher-leave.index')->with('success', 'Leave Request Updated Successfully.');
    }

    public function destroy($id)
    {
        $leaveRequest = TeacherLeaveApplication::findOrFail($id);
        $leaveRequest->delete();

        return redirect()->route('teacher-leave.index')->with('success', 'Leave Request Deleted Successfully.');
    }
}
