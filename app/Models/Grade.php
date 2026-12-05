<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $fillable = [
        'student_id',
        'assignment_score',
        'quiz_score',
        'speaking_score',
        'average',
    ];
}
