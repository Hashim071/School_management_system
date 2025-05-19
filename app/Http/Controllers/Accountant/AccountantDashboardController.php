<?php

namespace App\Http\Controllers\Accountant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AccountantDashboardController extends Controller
{
    public function index(){
        return view('accountants.dashboard');
    }
}
