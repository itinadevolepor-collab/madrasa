<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentAuthController extends Controller
{
    /**
     * Show student login form.
     */
    public function showLogin()
    {
        return view('student.login');
    }

    /**
     * Handle student login.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|string',
            'password' => 'required|string|min:6',
        ]);

        if (Auth::attempt($validated)) {
            $request->session()->regenerate();

            $user = Auth::user();
            if ($user->role === 'student') {
                return redirect()->route('student.dashboard')->with('success', 'Logged in successfully!');
            }

            // logout anyone who made it here by mistake
            Auth::logout();
            return back()->withErrors([
                'email' => 'You do not have a student account.',
            ])->onlyInput('email');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Logout student.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('student.login');
    }

    /**
     * Show student dashboard or landing page.
     */
    public function dashboard()
    {
        // prevent non-students from reaching this page even if authenticated
        if (Auth::user()->role !== 'student') {
            abort(403);
        }

        return view('student.dashboard');
    }
}
