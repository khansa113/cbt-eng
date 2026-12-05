<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpeakingRecording extends Model
{
    protected $fillable = [
        'student_id',
        'audio_file',
        'duration',
    ];
}
