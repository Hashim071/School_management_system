<?php

namespace App\Http\Controllers\Class;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\Teacher;
use App\Models\ManageClass;
use App\Models\Subject;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $schedules = Schedule::with('teacher', 'manageClass', 'subject')->paginate(10);
        $teachers = Teacher::with('staff')->get();
        $classes = ManageClass::all();
        $subjects = Subject::all();

        $selectedTeacher = null;
        if ($request->has('teacher_id')) {
            $selectedTeacher = \App\Models\Staff::with('teacher')->find($request->teacher_id);
        }

        return view('class.schedule', compact('schedules', 'teachers', 'classes', 'subjects', 'selectedTeacher'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required',
            'subjects' => 'required|array',
            'teachers' => 'required|array',
            'start_time' => 'required|array',
            'end_time' => 'required|array',
            'days' => 'required|array',
        ]);

        foreach ($request->subjects as $key => $subjectId) {
            $startTime = $request->start_time[$key];
            $endTime = $request->end_time[$key];

            // Convert times to 24-hour format for validation
            $startTimestamp = strtotime($startTime);
            $endTimestamp = strtotime($endTime);
            $minTime = strtotime("08:00 AM");
            $maxTime = strtotime("02:00 PM");

            // Condition 1: Ensure schedule is within 8 AM - 2 PM
            if ($startTimestamp < $minTime || $endTimestamp > $maxTime) {
                return redirect()->back()->with('error', 'Schedule must be between 8 AM and 2 PM.');
            }

            // Condition 2: Check for time conflicts with the same teacher and subject
            $conflict = Schedule::where('teacher_id', $request->teachers[$key])
                ->where(function ($query) use ($request, $subjectId) {
                    foreach ($request->days[$subjectId] ?? [] as $day) {
                        $query->orWhere('day', 'LIKE', "%$day%");
                    }
                })
                ->where(function ($query) use ($startTime, $endTime) {
                    $query->where(function ($q) use ($startTime, $endTime) {
                        $q->where('start_time', '<', $endTime)
                            ->where('end_time', '>', $startTime);
                    });
                })
                ->exists();


            if ($conflict) {
                // Return with error message if conflict found
                return redirect()->back()->with('error', '⚠️ Conflict: The selected teacher is already scheduled during this time.');
            }

            // Save Schedule if no conflict
            Schedule::create([
                'class_id' => $request->class_id,
                'subject_id' => $subjectId,
                'teacher_id' => $request->teachers[$key],
                'timings' => $startTime . ' - ' . $endTime,
                'start_time' => $startTime,
                'end_time' => $endTime,
                'day' => implode(', ', $request->days[$subjectId] ?? []),
            ]);
        }

        return redirect()->route('schedules.index')->with('success', 'Schedule added successfully');
    }

    public function update(Request $request, Schedule $schedule)
    {
        $request->validate([
            'teacher_id' => 'required',
            'class_id' => 'required',
            'subject_id' => 'required',
            'timings' => 'required|string',
            'day' => 'required|string'
        ]);

        $schedule->update($request->all());

        return redirect()->route('schedules.index')->with('success', 'Schedule updated successfully');
    }

    public function getSubjectsAndTeachers($classId)
    {
        $subjects = Subject::where('class_id', $classId)->get();
        $teachers = Teacher::with('staff')->get();

        // Add staff_name in response
        $formattedTeachers = $teachers->map(function ($teacher) {
            return [
                'id' => $teacher->id,
                'staff_name' => $teacher->staff->name ?? 'Unnamed',
            ];
        });

        return response()->json([
            'subjects' => $subjects,
            'teachers' => $formattedTeachers,
        ]);
    }

    public function getSchedule($classId, $teacherId)
    {
        $schedules = Schedule::where('class_id', $classId)
            ->where('teacher_id', $teacherId)
            ->with(['teacher.staff', 'manageClass', 'subject'])
            ->get();

        return response()->json($schedules->map(function ($schedule) {
            return [
                'teacher_name' => $schedule->teacher->staff->name ?? 'No Teacher Assigned',  // Safeguard for missing teacher
                'class_name' => $schedule->manageClass->name,
                'subject_name' => $schedule->subject->name,
                'timings' => $schedule->timings,
                'day' => $schedule->day,
            ];
        }));
    }

    public function getScheduleByTeacher($teacherId)
    {
        $schedules = Schedule::where('teacher_id', $teacherId)
            ->with(['teacher.staff', 'manageClass', 'subject']) // include 'teacher.staff'
            ->get();

        return response()->json($schedules->map(function ($schedule) {
            return [
                'teacher_name' => $schedule->teacher->staff->name ?? 'Unnamed',
                'class_name' => $schedule->manageClass->name,
                'subject_name' => $schedule->subject->name,
                'timings' => $schedule->timings,
                'day' => $schedule->day,
            ];
        }));
    }

    public function checkScheduleClash(Request $request)
    {
        $teacherId = $request->teacher_id;
        $days = $request->days ?? [];
        $startTime = $request->start_time;
        $endTime = $request->end_time;

        $clash = Schedule::where('teacher_id', $teacherId)
            ->where(function ($q) use ($days) {
                $q->where(function ($query) use ($days) {
                    foreach ($days as $day) {
                        $query->orWhere('day', 'LIKE', "%$day%");
                    }
                });
            })
            ->where(function ($q) use ($startTime, $endTime) {
                $q->whereBetween('timings', [$startTime, $endTime])
                    ->orWhereRaw('? BETWEEN SUBSTRING_INDEX(timings, " - ", 1) AND SUBSTRING_INDEX(timings, " - ", -1)', [$startTime])
                    ->orWhereRaw('? BETWEEN SUBSTRING_INDEX(timings, " - ", 1) AND SUBSTRING_INDEX(timings, " - ", -1)', [$endTime]);
            })
            ->exists();

        return response()->json(['clash' => $clash]);
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();

        return redirect()->route('schedules.index')->with('success', 'Schedule deleted successfully');
    }
}
