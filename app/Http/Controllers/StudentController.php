<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Store a new student.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'roll_no' => 'required|string|max:255',
            'class' => 'required|string|max:255',
            'username' => 'required|string|unique:users,username|max:255',
            'password' => 'required|string|min:6',
        ]);

        // Create the student user
        $student = User::create([
            'name' => $validated['name'],
            'email' => $validated['username'], // Use username as email for login
            'username' => $validated['username'],
            'roll_no' => $validated['roll_no'],
            'class' => $validated['class'],
            'password' => bcrypt($validated['password']),
            'role' => 'student',
        ]);

        return redirect()->route('admin.dashboard')->with('success', "Student '{$student->name}' added successfully!");
    }
}
