<?php

namespace App\Http\Controllers\Accountant;

use App\Models\Staff;
use App\Models\AdmitStudent;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AccountantDashboardController extends Controller
{
    public function index(){
        $totalStaff = Staff::count();
        $totalStudents = AdmitStudent::count();

        // Count teachers
        $totalTeachers = Staff::where('staff_type', 'teacher')->count();

        // OR get list of teachers
        $teachers = Staff::where('staff_type', 'teacher')->get();
        return view('accountants.dashboard',  compact('totalStaff', 'totalStudents', 'totalTeachers', 'teachers'));
    }
}
