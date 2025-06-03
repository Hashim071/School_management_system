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
        $user = Auth::user();

        $student = \App\Models\AdmitStudent::where('email', $user->email)->first();

        if ($student && $student->manageSection) {
            $section = $student->manageSection;
        }

        else {
            $section = null;
        }
        return view('admitstudents.class.manage_sections', compact('section'));
    }
}


