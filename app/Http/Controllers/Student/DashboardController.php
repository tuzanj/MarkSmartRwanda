<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Submission;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Get student's recent submissions
        $submissions = Submission::where('student_id', Auth::id()) // In real app, ensure student_id is set
            ->orWhereHas('assessment', function($q) {
                // Fallback: If we didn't link student_id properly in MVP upload, 
                // we might need another way. For now, let's assume student_id IS set 
                // or we show all for demo if student_id is null (careful!)
                // Better: Just show empty if none.
            })
            ->with(['assessment.subject'])
            ->latest()
            ->get();

        return view('student.dashboard', compact('submissions'));
    }
}
