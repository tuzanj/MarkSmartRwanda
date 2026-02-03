<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionScore extends Model
{
    use HasFactory;

    protected $fillable = [
        'submission_id', 'question_number', 'marks_awarded', 
        'ai_explanation', 'confidence_level', 'needs_review', 
        'teacher_correction'
    ];

    protected $casts = [
        'needs_review' => 'boolean',
    ];
}
