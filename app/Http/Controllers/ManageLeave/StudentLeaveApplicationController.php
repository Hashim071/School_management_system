<?php

namespace App\Http\Controllers\ManageLeave;

use App\Models\AdmitStudent;
use App\Models\LeaveType;
use App\Models\ManageClass;
use App\Models\ManageSection;
use App\Models\StudentLeaveApplication;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class StudentLeaveApplicationController extends Controller
{
    public function index()
{
    $leaveRequests = StudentLeaveApplication::with(['applicant', 'leaveType', 'class', 'section'])->get();
    $classes = ManageClass::all();
    $leaveTypes = LeaveType::whereNotNull('admit_student_id')->get(); // Fetch leave types for students

    // Fetch sections based on the first class (or handle the selection dynamically)
    $sections = ManageSection::all();

    return view('manageleave.student_leave', compact('leaveRequests', 'classes', 'leaveTypes', 'sections')); // Pass 'sections' to the view
}


    public function fetchSectionsByClass($classId)
    {
        $sections = ManageSection::where('class_id', $classId)->get();

        return response()->json(['sections' => $sections]);
    }

    public function fetchApplicantsByClass($classId)
    {
        $students = AdmitStudent::where('class_id', $classId)->get();

        return response()->json(['students' => $students]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required',
            'section_id' => 'required',
            'leave_type_id' => 'required',
            'applicant_id' => 'required',
            'leave_from' => 'required|date',
            'leave_to' => 'required|date',
            'leave_reason' => 'required|string',
        ]);

        StudentLeaveApplication::create([
            'class_id' => $request->class_id,
            'section_id' => $request->section_id,
            'leave_type_id' => $request->leave_type_id,
            'applicant_id' => $request->applicant_id,
            'leave_from' => $request->leave_from,
            'leave_to' => $request->leave_to,
            'leave_reason' => $request->leave_reason,
        ]);

        return redirect()->route('student-leave.index')->with('success', 'Leave Request Submitted Successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'class_id' => 'required',
            'section_id' => 'required',
            'leave_type_id' => 'required',
            'applicant_id' => 'required',
            'leave_from' => 'required|date',
            'leave_to' => 'required|date',
            'leave_reason' => 'required|string',
        ]);

        $leaveRequest = StudentLeaveApplication::findOrFail($id);
        $leaveRequest->update($request->all());

        return redirect()->route('student-leave.index')->with('success', 'Leave Request Updated Successfully.');
    }

    public function destroy($id)
    {
        $leaveRequest = StudentLeaveApplication::findOrFail($id);
        $leaveRequest->delete();

        return redirect()->route('student-leave.index')->with('success', 'Leave Request Deleted Successfully.');
    }
}
