<?php

namespace App\Http\Controllers\AdmitStudent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdmitStudentDashboardController extends Controller
{
    public function index(){
        return view('admitstudents.dashboard');
    }
}
