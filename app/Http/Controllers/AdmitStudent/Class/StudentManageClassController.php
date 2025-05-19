<?php

namespace App\Http\Controllers\AdmitStudent\Class;

use App\Models\AdmitStudent;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class StudentManageClassController extends Controller
{
    public function index()
    {
        // Fetch the logged-in user
        $user = Auth::user();

        // Fetch the student's AdmitStudent record using the user's email
        $student = AdmitStudent::where('email', $user->email)->first();

        if ($student && $student->manageClass) {
            // Fetch the class associated with the student
            $class = $student->manageClass;
        } else {
            // If no class is assigned, set class to null
            $class = null;
        }

        return view('admitstudents.class.manage_classes', compact('class'));
    }
}
