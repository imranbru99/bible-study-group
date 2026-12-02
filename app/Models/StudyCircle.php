<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudyCircle extends Model
{
    protected $table = 'study_circles';

    protected $fillable = ['circle_name', 'chapter_ref', 'meets_on', 'host_name', 'next_bringer', 'level', 'question'];

    protected $casts = ['meets_on' => 'date'];
}
