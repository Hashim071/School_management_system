<?php

namespace App\Http\Controllers\Teacher\Students;

use App\Models\ManageClass;
use App\Models\AdmitStudent;
use Illuminate\Http\Request;
use App\Models\ManageSection;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class TeacherAdmitStudentController extends Controller
{
    public function index()
    {
        $students = AdmitStudent::with(['manageClass', 'manageSection'])->paginate(10);
        $classes = ManageClass::all();
        $sections = ManageSection::all();

        return view('teachers.students.admit_student', compact('students', 'classes', 'sections'));
    }

    public function store(Request $request)
    {
        \Log::info('Store method called with request:', $request->all());

        $request->validate([
            'name' => 'required|string|max:255',
            'guardian' => 'required|string|max:255',
            'class_id' => 'required|exists:manage_classes,id',
            'section_id' => 'required|exists:manage_sections,id',
            'roll_no' => 'required|integer|unique:admit_students,roll_no',
            'birthday' => 'required|date',
            'gender' => 'required|in:Male,Female,Other',
            'address' => 'required|string',
            'phone_number' => 'required|string|max:20',
            'email' => 'required|email|unique:admit_students,email',
            'password' => 'required|string|min:6',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('students', 'public');
        }

        $student = AdmitStudent::create([
            'name' => $request->name,
            'guardian' => $request->guardian,
            'class_id' => $request->class_id,
            'section_id' => $request->section_id,
            'roll_no' => $request->roll_no,
            'birthday' => $request->birthday,
            'gender' => $request->gender,
            'address' => $request->address,
            'phone_number' => $request->phone_number,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'image' => $imagePath,
        ]);

        return redirect()->route('teachers.students.index')->with('success', 'Student admitted successfully.');
    }

    public function update(Request $request, $id)
    {
        $student = AdmitStudent::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'guardian' => 'required|string|max:255',
            'class_id' => 'required|exists:manage_classes,id',
            'section_id' => 'required|exists:manage_sections,id',
            'roll_no' => 'required|integer',
            'birthday' => 'required|date',
            'gender' => 'required|in:Male,Female,Other',
            'address' => 'required|string',
            'phone_number' => 'required|string|max:20',
            'email' => 'required|email',
            'password' => 'nullable|string|min:6',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except(['password', 'image']);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('students', 'public');
            $data['image'] = $imagePath;
        }

        $student->update($data);

        return redirect()->route('teachers.students.index')->with('success', 'Student updated successfully');
    }

    public function destroy(AdmitStudent $student)
    {
        $student->delete();
        return redirect()->route('teachers.students.index')->with('success', 'Student deleted successfully');
    }
}
