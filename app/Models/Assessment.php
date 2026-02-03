<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assessment extends Model
{
    use HasFactory;

    protected $fillable = [
        'teacher_id', 'subject_id', 'class_room_id', 
        'title', 'term', 'total_marks', 
        'instructions', 'question_paper_path'
    ];

    public function rubric()
    {
        return $this->hasOne(AssessmentRubric::class); // Current active rubric
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }
}
