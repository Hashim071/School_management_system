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

        return view('admin.dashboard', compact('totalStaff', 'totalStudents'));
    }
}
