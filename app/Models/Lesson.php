<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasFactory;

    protected $fillable = ['teacher_id', 'subject_id', 'class_room_id', 'title', 'description', 'topic'];

    public function files()
    {
        return $this->hasMany(LessonFile::class);
    }
    
    public function teacher() { return $this->belongsTo(User::class); }
    public function subject() { return $this->belongsTo(Subject::class); }
    public function classRoom() { return $this->belongsTo(ClassRoom::class); }
}
