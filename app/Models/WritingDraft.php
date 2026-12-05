<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WritingDraft extends Model
{
    protected $fillable = [
        'student_id',
        'title',
        'content',
        'word_count',
    ];
}
