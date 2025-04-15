<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StaffListController extends Controller
{
    // Show the list of all staff (teachers and accountants)
    public function index()
    {
        $staff = Staff::with(['teacher', 'accountant'])->paginate(10); // Eager loading teachers and accountants
        return view('staff.staff_list', compact('staff'));
    }

    // Store new staff
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'staff_type' => 'required|in:teacher,accountant',
            'gender' => 'required|in:Male,Female,Other',
            'salary' => 'required|numeric',
            'joining_date' => 'required|date',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('images/staff', 'public');
        }

        $staff = Staff::create([
            'name' => $validatedData['name'],
            'staff_type' => $validatedData['staff_type'],
            'gender' => $validatedData['gender'],
            'salary' => $validatedData['salary'],
            'joining_date' => $validatedData['joining_date'],
            'image' => $imagePath,
        ]);

        return redirect()->route('staff.index')->with('success', 'Staff added successfully');
    }

    // Update staff
    public function update(Request $request, Staff $staff)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'staff_type' => 'required|in:teacher,accountant',
            'gender' => 'required|in:Male,Female,Other',
            'salary' => 'required|numeric',
            'joining_date' => 'required|date',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagePath = $staff->image;

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($staff->image) {
                Storage::disk('public')->delete($staff->image);
            }

            // Store new image
            $imagePath = $request->file('image')->store('images/staff', 'public');
        }

        // Update staff fields
        $staff->update([
            'name' => $request->name,
            'staff_type' => $request->staff_type,
            'gender' => $request->gender,
            'salary' => $request->salary,
            'joining_date' => $request->joining_date,
            'image' => $imagePath, // Store the new image path
        ]);

        // Update teacher/accountant specific fields
        if ($staff->staff_type == 'teacher') {
            $staff->teacher->update([
                'subject_specialization' => $request->subject_specialization,
                'experience_years' => $request->experience_years ?? 0,
            ]);
        } elseif ($staff->staff_type == 'accountant') {
            $staff->accountant->update([
                'specialization' => $request->specialization,
                'experience_years' => $request->experience_years ?? 0,
            ]);
        }

        return redirect()->route('staff.index')->with('success', 'Staff updated successfully');
    }



    public function destroy(Staff $staff)
    {
        // Delete image if exists
        if ($staff->image) {
            Storage::disk('public')->delete($staff->image);
        }

        $staff->delete();

        return redirect()->route('staff.index')->with('success', 'Staff deleted successfully');
    }
}
