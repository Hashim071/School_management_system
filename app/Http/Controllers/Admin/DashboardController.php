<?php

namespace App\Http\Controllers\Admin;

use App\Models\Staff;
use App\Models\Branch;
use App\Models\Teacher;
use App\Models\Accountant;
use App\Models\AdmitStudent;
use Illuminate\Http\Request;
use App\Models\AcademicClass;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStaff = Staff::count();
        $totalStudents = AdmitStudent::count();

        // Count teachers
        $totalTeachers = Staff::where('staff_type', 'teacher')->count();

        // OR get list of teachers
        $teachers = Staff::where('staff_type', 'teacher')->get();

        return view('admin.dashboard', compact('totalStaff', 'totalStudents', 'totalTeachers', 'teachers'));
    }
}
