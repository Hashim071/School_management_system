<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login'); // This should match your Blade file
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

            // Redirect based on user role
            if ($user->role === 'owner') {
                return redirect()->route('admin.dashboard');
            } elseif ($user->role === 'staff') {
                // Redirect teacher to teacher's dashboard
                if ($user->role === 'staff') {
                    return redirect()->route('teachers.dashboard');
                }
            } elseif ($user->role === 'student') {
                return redirect()->route('student.dashboard');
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

