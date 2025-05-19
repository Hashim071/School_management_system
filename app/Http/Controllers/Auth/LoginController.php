<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Skip staff check for the owner role
            if ($user->role === 'owner') {
                return redirect()->route('admin.dashboard');
            }

            // Check if user has associated staff record only for staff roles
            if ($user->role === 'staff') {
                $user->load('staff');  // Eager load staff relationship

                if (!$user->staff) {
                    return redirect()->route('login')->withErrors(['error' => 'No staff record found.']);
                }

                // Redirect based on the user's role
                if ($user->staff->staff_type === 'teacher') {
                    return redirect()->route('teachers.dashboard');
                }

                if ($user->staff->staff_type === 'accountant') {
                    return redirect()->route('accountants.dashboard');
                }
            }

            // Redirect students based on their role
            if ($user->role === 'student') {
                return redirect()->route('admitstudents.dashboard');
            }

            return redirect()->route('login')->withErrors(['error' => 'Unauthorized role.']);
        }

        return back()->withErrors(['error' => 'Invalid credentials. Please try again.']);
    }


    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
