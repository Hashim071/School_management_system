<?php

namespace App\Http\Controllers\AdmitStudent\StudentSchedule;

use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Schedule;
use App\Models\ManageClass;
use App\Models\AdmitStudent;
use Illuminate\Http\Request;
use App\Models\ManageSection;
use App\Models\StudentSchedule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AdmitStudentScheduleController extends Controller
{
    public function index(Request $request)
    {
        $classes = ManageClass::all();
        $sections = ManageSection::all();
        $teachers = Teacher::all();

        $student = AdmitStudent::where('email', auth()->user()->email)->first();

        $query = StudentSchedule::with('student', 'schedule.teacher', 'manageClass', 'manageSection');

        if ($student) {
            // Filter only the student's class and section
            $query->where('class_id', $student->class_id)
                ->where('section_id', $student->section_id);
        }

        $schedulesData = $query->get();

        // You can optionally skip loading all students if not needed on frontend
        $students = AdmitStudent::all();
        $schedules = Schedule::with('teacher.staff')->get();

        return view('admitstudents.studentschedule.student_schedule', compact(
            'classes',
            'sections',
            'teachers',
            'schedulesData',
            'students',
            'schedules',
            'student'
        ));
    }

    public function fetchStudentScheduleById($studentId)
    {
        $schedules = StudentSchedule::with([
            'schedule.subject',
            'schedule.teacher.staff',
            'manageClass',  // ensure manageClass relation loaded
            'manageSection'
        ])->where('student_id', $studentId)->get();

        $response = $schedules->map(function ($item) {
            return [
                'teacher_name' => $item->schedule->teacher->staff->name ?? 'N/A',
                'class_name' => $item->manageClass->name ?? 'N/A',
                'subject_name' => $item->schedule->subject->name ?? 'N/A',
                'room_no' => $item->manageClass->numeric_name ?? 'N/A',  // Add this here
                'timings' => $item->schedule->timings ?? '-',
                'day' => $item->schedule->day ?? '-',
            ];
        });

        return response()->json($response);
    }



}
