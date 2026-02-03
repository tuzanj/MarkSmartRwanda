<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssessmentRubric extends Model
{
    use HasFactory;

    protected $fillable = ['assessment_id', 'rubric_data', 'version', 'is_locked', 'approved_at'];

    protected $casts = [
        'rubric_data' => 'array',
        'is_locked' => 'boolean',
        'approved_at' => 'datetime',
    ];
}
