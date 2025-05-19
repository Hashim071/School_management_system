<?php

namespace App\Http\Controllers\Class;

use App\Models\Teacher;
use App\Models\Schedule;
use App\Models\ManageClass;
use App\Models\AdmitStudent;
use Illuminate\Http\Request;
use App\Models\ManageSection;
use App\Models\StudentSchedule;
use App\Http\Controllers\Controller;

class StudentScheduleController extends Controller
{
    // Display the student schedule form with class and section data
    public function index(Request $request)
    {
        // Fetch all necessary data
        $classes = ManageClass::all();  // Assuming you have a class model
        $sections = ManageSection::all(); // Assuming you have a section model
        $teachers = Teacher::all(); // Fetch all teachers from the Teacher model

        // Fetch schedules if needed
        $schedulesData = StudentSchedule::with('schedule.teacher', 'manageClass', 'manageSection')->get();

        // Pass the data to the view
        return view('class.student_schedule', compact('classes', 'sections', 'teachers', 'schedulesData'));
    }

    // Store the student's schedule
    public function store(Request $request)
    {
        // Validate the incoming request data
        $request->validate([
            'class_id' => 'required',
            'section_id' => 'required',
        ]);

        // Create the new schedule record
        $studentSchedule = StudentSchedule::create([
            'class_id' => $request->class_id,
            'section_id' => $request->section_id,
            // Assuming student_id and schedule_id will also be included if needed
        ]);

        // Fetch the updated schedules based on the selected class and section
        $schedulesData = StudentSchedule::with('schedule.teacher', 'manageClass', 'manageSection')
            ->where('class_id', $request->class_id)
            ->where('section_id', $request->section_id)
            ->get();

        // Return to the view with the updated schedule data
        return redirect()->route('student_schedule.index')->with('success', 'Schedule assigned successfully')
            ->with('schedulesData', $schedulesData);
    }


    // Update the student's schedule
    public function update(Request $request, $id)
    {
        $schedule = StudentSchedule::findOrFail($id);
        $schedule->update($request->all());

        return redirect()->route('student_schedule.index')->with('success', 'Schedule updated successfully');
    }

    // Add this method to your StudentScheduleController

    public function fetchSchedules(Request $request, $classId, $sectionId)
    {
        // Fetch the student schedules based on the selected class and section
        $schedules = StudentSchedule::with('student', 'schedule', 'manageClass', 'manageSection')
            ->where('class_id', $classId)
            ->where('section_id', $sectionId)
            ->get();

        // Return the filtered schedules as HTML
        $html = '';
        foreach ($schedules as $schedule) {
            $teacherName = $schedule->schedule->teacher ? $schedule->schedule->teacher->name : 'N/A'; // Assuming you have a teacher relation in the Schedule model

            $html .= '<tr>';
            $html .= '<td>' . $schedule->id . '</td>';
            $html .= '<td>' . $teacherName . '</td>'; // Display teacher's name
            $html .= '<td>' . $schedule->schedule->subject->name . '</td>';
            $html .= '<td>' . $schedule->manageClass->name . '</td>';
            $html .= '<td>' . $schedule->manageSection->name . '</td>';
            $html .= '<td>' . $schedule->schedule->timings . '</td>';
            $html .= '<td>
                    <button class="btn btn-warning">Edit</button>
                    <button class="btn btn-danger">Delete</button>
                    <button class="btn btn-success">View</button>
                  </td>';
            $html .= '</tr>';
        }

        return response()->json(['html' => $html]);
    }



    // Delete the student's schedule
    public function destroy($id)
    {
        $schedule = StudentSchedule::findOrFail($id);
        $schedule->delete();

        return redirect()->route('student_schedule.index')->with('success', 'Schedule deleted successfully');
    }
}


