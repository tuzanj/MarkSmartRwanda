<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'action', 'target_type', 'target_id', 'details'];

    protected $casts = [
        'details' => 'array',
    ];

    public function target()
    {
        return $this->morphTo();
    }
}
