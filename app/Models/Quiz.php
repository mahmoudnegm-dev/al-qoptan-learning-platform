<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    protected $fillable = ['subject_id', 'lesson_id', 'title', 'description', 'duration_minutes', 'pass_score', 'is_published'];

    protected $casts = ['is_published' => 'boolean'];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    public function questions()
    {
        return $this->hasMany(QuizQuestion::class)->orderBy('position');
    }

    public function attempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function bestAttemptFor(?User $user): ?QuizAttempt
    {
        return $user ? $this->attempts()->where('user_id', $user->id)->whereNotNull('finished_at')->orderByDesc('score')->first() : null;
    }

    public function totalPoints(): int
    {
        return (int) $this->questions()->sum('points');
    }
}
