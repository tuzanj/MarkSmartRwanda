<?php

namespace App\Livewire\Teacher;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Assessment;
use App\Models\Submission;
use App\Models\SubmissionFile;
use App\Services\MarkingService;
use Illuminate\Support\Facades\Auth;

class SubmissionUpload extends Component
{
    use WithFileUploads;

    public $assessment_id;
    public $student_name; // MVP: Manual entry if student portal isn't ready
    public $files = [];

    public function save(MarkingService $markingService)
    {
        $this->validate([
            'assessment_id' => 'required',
            'student_name' => 'required',
            'files.*' => 'required|file|mimes:pdf,jpg,png|max:10240', // 10MB max
        ]);

        // 1. Create Submission
        $submission = Submission::create([
            'assessment_id' => $this->assessment_id,
            'student_id' => null, // TODO: Link to actual student user if exists
            'status' => 'pending',
            'obtained_marks' => 0,
        ]);

        // 2. Save Files
        foreach ($this->files as $file) {
            $path = $file->store('submissions', 'public');
            
            SubmissionFile::create([
                'submission_id' => $submission->id,
                'file_path' => $path,
                'file_type' => $file->extension(),
            ]);
        }

        // 3. Trigger AI Marking (Queue in production, sync for MVP)
        // In a real app, dispatch job: ProcessSubmission::dispatch($submission);
        $markingService->markSubmission($submission);

        session()->flash('status', 'Submission uploaded and sent for marking.');
        $this->reset(['student_name', 'files']);
    }

    public function render()
    {
        return view('livewire.teacher.submission-upload', [
            'assessments' => Assessment::where('teacher_id', Auth::id())->latest()->get(),
        ]);
    }
}
