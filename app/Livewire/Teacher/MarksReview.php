<?php

namespace App\Livewire\Teacher;

use Livewire\Component;
use App\Models\Assessment;
use App\Models\Submission;
use App\Models\QuestionScore;
use Illuminate\Support\Facades\Auth;

class MarksReview extends Component
{
    public $assessment_id;
    public $selected_submission_id;
    
    // Editing
    public $scores = [];

    public function updatedAssessmentId()
    {
        $this->selected_submission_id = null;
    }

    public function selectSubmission($submissionId)
    {
        $this->selected_submission_id = $submissionId;
        $submission = Submission::with('questionScores')->find($submissionId);
        
        $this->scores = [];
        foreach ($submission->questionScores as $score) {
            $this->scores[$score->id] = [
                'marks_awarded' => $score->marks_awarded,
                'teacher_correction' => $score->teacher_correction
            ];
        }
    }

    public function saveCorrection()
    {
        foreach ($this->scores as $scoreId => $data) {
            $score = QuestionScore::find($scoreId);
            $score->update([
                'marks_awarded' => $data['marks_awarded'],
                'teacher_correction' => $data['teacher_correction'],
                'needs_review' => false
            ]);
        }

        // Recalculate total
        $submission = Submission::find($this->selected_submission_id);
        $total = $submission->questionScores->sum('marks_awarded');
        $submission->update(['obtained_marks' => $total]);

        session()->flash('status', 'Marks updated successfully.');
        $this->selectSubmission($this->selected_submission_id); // Refresh
    }

    public function render()
    {
        $assessments = Assessment::where('teacher_id', Auth::id())->latest()->get();
        
        $submissions = [];
        if ($this->assessment_id) {
            $submissions = Submission::where('assessment_id', $this->assessment_id)
                ->with('files')
                ->get();
        }

        $selectedSubmission = null;
        if ($this->selected_submission_id) {
            $selectedSubmission = Submission::with(['questionScores', 'files'])->find($this->selected_submission_id);
        }

        return view('livewire.teacher.marks-review', [
            'assessments' => $assessments,
            'submissions' => $submissions,
            'selectedSubmission' => $selectedSubmission
        ]);
    }
}
