<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    protected $fillable = [
        'assignment_id',
        'student_id',
        'file_path',
        'drive_link',
        'status',
        'remedial_access',
        'remedial_note',
        'score',
        'feedback',
        'submitted_at',
    ];

    protected $casts = [
        'remedial_access' => 'boolean',
        'submitted_at' => 'datetime',
    ];

    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
