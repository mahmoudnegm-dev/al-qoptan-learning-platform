<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Where a student stopped in a lesson, so the player can resume. */
class LessonView extends Model
{
    protected $fillable = ['user_id', 'lesson_id', 'position'];

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
