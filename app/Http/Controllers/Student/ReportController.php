<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function show(Submission $submission)
    {
        // Security check: Ensure the submission belongs to the logged-in student
        if ($submission->student_id && $submission->student_id !== Auth::id()) {
            abort(403);
        }

        // Load relationships
        $submission->load(['assessment.subject', 'assessment.classRoom', 'questionScores']);

        return view('student.report', compact('submission'));
    }
}
