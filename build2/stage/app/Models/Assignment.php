<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $fillable = ['subject_id', 'grade_id', 'lesson_id', 'title', 'instructions', 'due_at', 'max_score', 'is_published'];

    protected $casts = ['due_at' => 'datetime', 'is_published' => 'boolean'];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    public function submissions()
    {
        return $this->hasMany(AssignmentSubmission::class);
    }

    public function submissionFor(?User $user)
    {
        return $user ? $this->submissions()->where('user_id', $user->id)->first() : null;
    }

    public function isOverdue(): bool
    {
        return $this->due_at !== null && $this->due_at->isPast();
    }
}
