<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    /**
     * Store a new subject.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject_name' => 'required|string|max:255',
            'class' => 'required|string|max:255',
        ]);

        Subject::create($validated);

        return redirect()->route('admin.dashboard')->with('success', "Subject '{$validated['subject_name']}' added to class {$validated['class']} successfully!");
    }
}
