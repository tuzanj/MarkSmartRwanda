<?php

namespace App\Livewire\Teacher;

use Livewire\Component;
use App\Models\Subject;
use App\Models\ClassRoom;
use App\Models\Assessment;
use App\Models\AssessmentRubric;
use Illuminate\Support\Facades\Auth;

class AssessmentCreate extends Component
{
    public $title;
    public $term;
    public $subject_id;
    public $class_room_id;
    public $total_marks;
    public $instructions;
    
    public $questions = [];

    public function mount()
    {
        $this->questions = [
            ['question' => '', 'answer' => '', 'marks' => 1]
        ];
    }

    public function addQuestion()
    {
        $this->questions[] = ['question' => '', 'answer' => '', 'marks' => 1];
    }

    public function removeQuestion($index)
    {
        unset($this->questions[$index]);
        $this->questions = array_values($this->questions);
    }

    public function save()
    {
        $this->validate([
            'title' => 'required',
            'subject_id' => 'required',
            'class_room_id' => 'required',
            'questions.*.question' => 'required',
            'questions.*.marks' => 'required|numeric|min:1',
        ]);

        $assessment = Assessment::create([
            'teacher_id' => Auth::id(),
            'subject_id' => $this->subject_id,
            'class_room_id' => $this->class_room_id,
            'title' => $this->title,
            'term' => $this->term,
            'total_marks' => collect($this->questions)->sum('marks'),
            'instructions' => $this->instructions,
        ]);

        AssessmentRubric::create([
            'assessment_id' => $assessment->id,
            'rubric_data' => $this->questions,
            'version' => 1,
        ]);

        session()->flash('status', 'Assessment created successfully.');
        return redirect()->route('teacher.dashboard');
    }

    public function render()
    {
        return view('livewire.teacher.assessment-create', [
            'subjects' => Subject::all(),
            'classes' => ClassRoom::all(),
        ]);
    }
}
