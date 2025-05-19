<?php

// namespace App\Http\Controllers\AdmitStudent\Subject;

// use App\Models\Subject;
// use App\Models\Teacher;
// use App\Models\ManageClass;
// use Illuminate\Http\Request;
// use App\Http\Controllers\Controller;

// class StudentSubjectController extends Controller
// {
//     public function index()
//     {
//         $subjects = Subject::with(['manageClass', 'teacher.staff'])->paginate(10);
//         $classes = ManageClass::all();
//         $teachers = Teacher::with('staff')->get();
//         return view('admitstudents.subjects.subject', compact('subjects', 'classes', 'teachers'));
//     }

//     public function store(Request $request)
//     {
//         $request->validate([
//             'name' => 'required|string|max:255',
//             'class_id' => 'required|exists:manage_classes,id',
//             'teacher_id' => 'nullable|exists:teachers,id',
//         ]);

//         Subject::create($request->all());

//         return redirect()->route('subjects.index')->with('success', 'Subject added successfully');
//     }

//     public function update(Request $request, Subject $subject)
//     {
//         $request->validate([
//             'name' => 'required|string|max:255',
//             'class_id' => 'required|exists:manage_classes,id',
//             'teacher_id' => 'nullable|exists:teachers,id',
//         ]);

//         $subject->update($request->all());

//         return redirect()->route('subjects.index')->with('success', 'Subject updated successfully');
//     }

//     public function getSubjectsByClass($classId)
//     {
//         $subjects = Subject::where('class_id', $classId)->select('id', 'name')->get();

//         return response()->json($subjects);
//     }

//     public function destroy(Subject $subject)
//     {
//         $subject->delete();

//         return redirect()->route('subjects.index')->with('success', 'Subject deleted successfully');
//     }
// }
