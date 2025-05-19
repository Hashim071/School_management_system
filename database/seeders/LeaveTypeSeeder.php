<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LeaveType;
use App\Models\Staff;
use App\Models\AdmitStudent;

class LeaveTypeSeeder extends Seeder
{
    public function run()
    {
        // Example for teachers
        $teacherStaff = Staff::where('staff_type', 'teacher')->first(); // Fetching the first teacher
        LeaveType::create([
            'staff_id' => $teacherStaff->id, // Use staff_id instead of staff_type
            'leave_type' => 'Sick Leave',
            'total_leave' => 12,
        ]);

        LeaveType::create([
            'staff_id' => $teacherStaff->id, // Use staff_id
            'leave_type' => 'Casual Leave',
            'total_leave' => 10,
        ]);

        // Example for accountants
        $accountantStaff = Staff::where('staff_type', 'accountant')->first(); // Fetching the first accountant
        LeaveType::create([
            'staff_id' => $accountantStaff->id, // Use staff_id
            'leave_type' => 'Sick Leave',
            'total_leave' => 8,
        ]);

        LeaveType::create([
            'staff_id' => $accountantStaff->id, // Use staff_id
            'leave_type' => 'Casual Leave',
            'total_leave' => 7,
        ]);

        // Example for students
        $student = AdmitStudent::first(); // Fetching the first admit student
        LeaveType::create([
            'admit_student_id' => $student->id, // Use admit_student_id
            'leave_type' => 'Medical Leave',
            'total_leave' => 5,
        ]);

        LeaveType::create([
            'admit_student_id' => $student->id, // Use admit_student_id
            'leave_type' => 'Personal Leave',
            'total_leave' => 3,
        ]);
    }
}
