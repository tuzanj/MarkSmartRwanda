<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = ['assessment_id', 'student_id', 'status', 'obtained_marks', 'teacher_feedback'];

    public function files()
    {
        return $this->hasMany(SubmissionFile::class);
    }

    public function questionScores()
    {
        return $this->hasMany(QuestionScore::class);
    }
    
    public function student() { return $this->belongsTo(User::class, 'student_id'); }
    public function assessment() { return $this->belongsTo(Assessment::class); }
}
