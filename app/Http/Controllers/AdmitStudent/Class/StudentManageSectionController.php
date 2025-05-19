<?php

namespace App\Http\Controllers\AdmitStudent\Class;

use App\Models\Teacher;
use App\Models\ManageClass;
use Illuminate\Http\Request;
use App\Models\ManageSection;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class StudentManageSectionController extends Controller
{
    public function index()
    {
        // Fetch the logged-in user
        $user = Auth::user();

        // Fetch the student's AdmitStudent record using the user's email (or another identifier)
        $student = \App\Models\AdmitStudent::where('email', $user->email)->first(); // Adjust as needed

        // Fetch the student's section based on the student record
        if ($student && $student->manageSection) {
            // Fetch the section associated with the student
            $section = $student->manageSection;
        } else {
            // If no section is assigned, set section to null
            $section = null;
        }

        // Return the view with the section data (or null if no section)
        return view('admitstudents.class.manage_sections', compact('section'));
    }
}


