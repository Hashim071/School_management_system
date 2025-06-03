<?php

namespace App\Http\Controllers\ManageLeave;

use App\Models\Staff;
use App\Models\LeaveType;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\TeacherLeaveApplication;

class TeacherLeaveApplicationController extends Controller
{
    public function index()
    {
        $leaveRequests = TeacherLeaveApplication::with(['staff', 'leaveType'])->get();
        $leaveTypes = LeaveType::all();

        return view('manageleave.teacher_leave', compact('leaveRequests', 'leaveTypes'));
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

        TeacherLeaveApplication::create([
            'staff_id' => $request->applicant_id,
            'leave_type_id' => $request->leave_type_id,
            'leave_from' => $request->leave_from,
            'leave_to' => $request->leave_to,
            'leave_reason' => $request->leave_reason,
            'status' => 'new',  // default status as 'pending' (New)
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

    public function changeStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,declined',
        ]);

        $leaveRequest = TeacherLeaveApplication::findOrFail($id);
        $leaveRequest->status = $request->status;
        $leaveRequest->save();

        return redirect()->route('teacher-leave.index')->with('success', 'Leave request status updated successfully.');
    }


    public function destroy($id)
    {
        $leaveRequest = TeacherLeaveApplication::findOrFail($id);
        $leaveRequest->delete();

        return redirect()->route('teacher-leave.index')->with('success', 'Leave Request Deleted Successfully.');
    }
}
