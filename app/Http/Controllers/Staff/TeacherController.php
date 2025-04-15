<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::with('staff')->paginate(10);
        return view('staff.teacher', compact('teachers'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'birthday' => 'required|date',
            'gender' => 'required|in:Male,Female,Other',
            'address' => 'required|string',
            'phone' => 'required|string|unique:staff,phone',
            'email' => 'required|email|unique:staff,email',
            'salary' => 'required|numeric|min:0',
            'joining_date' => 'required|date',
            'subject_specialization' => 'nullable|string|max:255',
            'experience_years' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Validate image
        ]);

        try {
            \DB::beginTransaction(); // Start Transaction

            // Upload image if available
            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('images', 'public'); // Store in public/images directory
            }

            // Create staff record
            $staff = Staff::create([
                'user_id' => auth()->id(),
                'staff_type' => 'teacher',
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'birthday' => $request->birthday,
                'gender' => $request->gender,
                'address' => $request->address,
                'salary' => $request->salary,
                'joining_date' => $request->joining_date,
                'status' => 'active',
                'image' => $imagePath, // Store the image path in the database
            ]);

            // Create teacher record linked to staff
            Teacher::create([
                'staff_id' => $staff->id,
                'subject_specialization' => $request->subject_specialization,
                'experience_years' => $request->experience_years ?? 0
            ]);

            \DB::commit(); // Commit Transaction

            return redirect()->route('teachers.index')->with('success', 'Teacher added successfully.');

        } catch (\Exception $e) {
            \DB::rollback(); // Rollback Transaction on Error
            \Log::error('Error adding teacher: ' . $e->getMessage()); // Log error
            return back()->with('error', 'Failed to add teacher. Please try again.');
        }
    }


    public function update(Request $request, $id)
    {
        $teacher = Teacher::findOrFail($id);
        $staff = $teacher->staff;

        $request->validate([
            'name' => 'required|string|max:255',
            'birthday' => 'required|date',
            'gender' => 'required|in:Male,Female,Other',
            'address' => 'required|string',
            'phone' => 'required|string|unique:staff,phone,' . $staff->id,
            'email' => 'required|email|unique:staff,email,' . $staff->id,
            'salary' => 'required|numeric|min:0',
            'joining_date' => 'required|date',
            'subject_specialization' => 'nullable|string|max:255',
            'experience_years' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Validate image
        ]);

        try {
            \DB::beginTransaction(); // Start Transaction

            // Upload image if available
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($staff->image) {
                    \Storage::delete('public/images/' . $staff->image);
                }
                // Store new image
                $imagePath = $request->file('image')->store('images', 'public');
            } else {
                $imagePath = $staff->image; // Keep the old image if no new one is uploaded
            }

            // Update staff details
            $staff->update([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'birthday' => $request->birthday,
                'gender' => $request->gender,
                'address' => $request->address,
                'salary' => $request->salary,
                'joining_date' => $request->joining_date,
                'image' => $imagePath, // Update the image path
            ]);

            // Update teacher details
            $teacher->update([
                'subject_specialization' => $request->subject_specialization,
                'experience_years' => $request->experience_years
            ]);

            \DB::commit(); // Commit Transaction

            return redirect()->route('teachers.index')->with('success', 'Teacher updated successfully.');

        } catch (\Exception $e) {
            \DB::rollback(); // Rollback Transaction on Error
            \Log::error('Error updating teacher: ' . $e->getMessage()); // Log error
            return back()->with('error', 'Failed to update teacher. Please try again.');
        }
    }

    public function destroy($id)
    {
        try {
            \DB::beginTransaction(); // Start Transaction

            $teacher = Teacher::findOrFail($id);
            $staff = $teacher->staff;

            // Delete teacher record first
            $teacher->delete();

            // Delete associated staff record
            $staff->delete();

            \DB::commit(); // Commit Transaction

            return redirect()->route('teachers.index')->with('success', 'Teacher deleted successfully.');

        } catch (\Exception $e) {
            \DB::rollback(); // Rollback Transaction on Error
            \Log::error('Error deleting teacher: ' . $e->getMessage()); // Log error
            return back()->with('error', 'Failed to delete teacher. Please try again.');
        }
    }

}
