<?php

namespace App\Http\Controllers\ManageLeave;

use App\Http\Controllers\Controller;
use App\Models\LeaveType;
use App\Models\Staff;
use App\Models\Teacher;
use App\Models\Accountant;
use App\Models\AdmitStudent;
use Illuminate\Http\Request;

class LeaveTypeController extends Controller
{
    public function index()
    {
        $leaveTypes = LeaveType::with(['staff', 'admitStudent'])->get(); // Eager load both staff and admitStudent
        return view('manageleave.leave_type', compact('leaveTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'staff_type' => 'required|in:teacher,accountant,admit_student,N/A',
            'leave_type' => 'required|string|max:255',
            'total_leave' => 'required|integer',
        ]);

        // Determine the staff_id or admit_student_id based on staff_type
        $staffId = null;
        $admitStudentId = null;

        if ($request->staff_type == 'teacher' || $request->staff_type == 'accountant') {
            // Fetch the staff record based on the selected type (teacher or accountant)
            $staff = Staff::where('staff_type', $request->staff_type)->first();
            $staffId = $staff ? $staff->id : null;
        } elseif ($request->staff_type == 'admit_student') {
            // Fetch the student record
            $student = AdmitStudent::first(); // Fetch the first student (you may want to modify this logic)
            $admitStudentId = $student ? $student->id : null;
        } elseif ($request->staff_type == 'N/A') {
            // For N/A, make both IDs null
            $staffId = null;
            $admitStudentId = null;
        }

        // Store the leave type
        LeaveType::create([
            'staff_id' => $staffId,
            'admit_student_id' => $admitStudentId,
            'leave_type' => $request->leave_type,
            'total_leave' => $request->total_leave,
        ]);

        return redirect()->route('leave-type.index')->with('success', 'Leave Type added successfully.');
    }



    public function update(Request $request, $id)
    {
        $request->validate([
            'staff_type' => 'required|in:teacher,accountant,admit_student,N/A',
            'leave_type' => 'required|string|max:255',
            'total_leave' => 'required|integer',
        ]);

        // Find the leave type by ID
        $leaveType = LeaveType::findOrFail($id);

        // Determine the staff_id or admit_student_id based on staff_type
        $staffId = null;
        $admitStudentId = null;

        if ($request->staff_type == 'teacher' || $request->staff_type == 'accountant') {
            // Fetch the staff record based on the selected type (teacher or accountant)
            $staff = Staff::where('staff_type', $request->staff_type)->first();
            $staffId = $staff ? $staff->id : null;
        } elseif ($request->staff_type == 'admit_student') {
            // Fetch the student record
            $student = AdmitStudent::first(); // Fetch the first student (you may want to modify this logic)
            $admitStudentId = $student ? $student->id : null;
        } elseif ($request->staff_type == 'N/A') {
            // For N/A, make both IDs null
            $staffId = null;
            $admitStudentId = null;
        }

        // Update the leave type with new values
        $leaveType->update([
            'staff_id' => $staffId,
            'admit_student_id' => $admitStudentId,
            'leave_type' => $request->leave_type,
            'total_leave' => $request->total_leave,
        ]);

        return redirect()->route('leave-type.index')->with('success', 'Leave Type updated successfully.');
    }


    public function destroy($id)
    {
        $leaveType = LeaveType::findOrFail($id);
        $leaveType->delete();

        return redirect()->route('leave-type.index')->with('success', 'Leave Type deleted successfully.');
    }

}
