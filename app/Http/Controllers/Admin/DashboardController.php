<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Accountant;
use App\Models\AcademicClass;
use App\Models\Branch;

class DashboardController extends Controller
{
    public function index()
    {


        // Return dashboard view with data
        return view('admin.dashboard', );
    }
}
