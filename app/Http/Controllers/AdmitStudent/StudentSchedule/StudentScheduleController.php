<?php

// namespace App\Http\Controllers\AdmitStudent\StudentSchedule;

// use App\Models\Subject;
// use App\Models\Teacher;
// use App\Models\Schedule;
// use App\Models\ManageClass;
// use Illuminate\Http\Request;
// use App\Http\Controllers\Controller;

// class StudentScheduleController extends Controller
// {
//     public function index()
//     {
//         $schedules = Schedule::with('teacher', 'manageClass', 'subject')->paginate(10);
//         $teachers = Teacher::with('staff')->get();  // Load teachers along with their staff information
//         $classes = ManageClass::all();
//         $subjects = Subject::all();

//         return view('admitstudents.studentschedule.student_schedule', compact('schedules', 'teachers', 'classes', 'subjects'));
//     }

//     public function getSchedule($classId, $teacherId)
//     {
//         $schedules = Schedule::where('class_id', $classId)
//             ->where('teacher_id', $teacherId)
//             ->with(['teacher.staff', 'manageClass', 'subject'])
//             ->get();

//         return response()->json($schedules->map(function ($schedule) {
//             return [
//                 'teacher_name' => $schedule->teacher->staff->name ?? 'No Teacher Assigned',  // Safeguard for missing teacher
//                 'class_name' => $schedule->manageClass->name,
//                 'subject_name' => $schedule->subject->name,
//                 'timings' => $schedule->timings,
//                 'day' => $schedule->day,
//             ];
//         }));
//     }




// }
