<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    protected $fillable = [
        'teacher_id',
        'class_id',
        'title',
        'description',
        'skill',
        'difficulty',
        'timer',
        'schedule_at',
        'total_questions',
        'total_weight',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'schedule_at' => 'datetime',
        ];
    }

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function attempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }
}
