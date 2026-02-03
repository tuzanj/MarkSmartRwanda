<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassRoom extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function students()
    {
        return $this->belongsToMany(User::class, 'student_enrollments', 'class_room_id', 'user_id');
    }

    public function teachers()
    {
        return $this->belongsToMany(User::class, 'teacher_allocations', 'class_room_id', 'user_id')
                    ->withPivot('subject_id');
    }
}
