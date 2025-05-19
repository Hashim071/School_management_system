<?php

namespace App\Http\Controllers\Accountant\Academic;

use Illuminate\Http\Request;
use App\Models\AcademicSession;
use App\Http\Controllers\Controller;

class SessionController extends Controller
{
    public function index()
    {
        $academicSessions = AcademicSession::orderBy('start_date', 'desc')->paginate(10);
        return view('accountants.academic.academic_session', compact('academicSessions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'session_name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        AcademicSession::create($request->all());

        return redirect()->route('accountants.academic_sessions.index')->with('success', 'Academic session added successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'session_name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        $session = AcademicSession::findOrFail($id);
        $session->update($request->all());

        return redirect()->route('accountants.academic_sessions.index')->with('success', 'Academic session updated successfully.');
    }

    public function destroy($id)
    {
        $session = AcademicSession::findOrFail($id);
        $session->delete();

        return redirect()->route('accountants.academic_sessions.index')->with('success', 'Academic session deleted successfully.');
    }
}
