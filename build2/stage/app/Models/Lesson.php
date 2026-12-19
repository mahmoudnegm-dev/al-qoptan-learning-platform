<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $fillable = [
        'unit_id', 'title', 'description', 'duration_minutes', 'objectives', 'image',
        'video_url', 'bank_url', 'answer_url', 'is_free', 'is_published', 'position',
    ];

    protected $casts = ['is_free' => 'boolean', 'is_published' => 'boolean'];

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function grade()
    {
        return $this->unit?->grade;
    }

    public function subject()
    {
        return $this->unit?->subject;
    }

    public function resources()
    {
        return $this->hasMany(LessonResource::class);
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }

    /** Pull the 11-character id out of any YouTube link, or null. */
    public function youtubeId(): ?string
    {
        $url = trim((string) $this->video_url);

        if ($url === '') {
            return null;
        }

        if (preg_match('~^[A-Za-z0-9_-]{11}$~', $url)) {
            return $url;
        }

        if (preg_match('~(?:youtu\.be/|v=|/embed/|/shorts/|/live/)([A-Za-z0-9_-]{11})~', $url, $m)) {
            return $m[1];
        }

        return null;
    }

    public function hasVideo(): bool
    {
        return $this->youtubeId() !== null;
    }

    public function progressFor(?User $user): ?object
    {
        if (! $user) {
            return null;
        }

        return $user->completedLessons()->where('lessons.id', $this->id)->first()?->pivot;
    }

    public function isDoneBy(?User $user): bool
    {
        return $this->progressFor($user) !== null;
    }

    /** Seconds watched last time, for "كمّل من حيث وقفت". */
    public function resumePosition(?User $user): int
    {
        if (! $user) {
            return 0;
        }

        return (int) (LessonView::where('user_id', $user->id)->where('lesson_id', $this->id)->value('position') ?? 0);
    }
}
