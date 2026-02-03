<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentEnrollment extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'class_room_id'];

    public function student() { return $this->belongsTo(User::class, 'user_id'); }
    public function classRoom() { return $this->belongsTo(ClassRoom::class); }
}
