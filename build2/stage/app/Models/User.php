<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'phone', 'password', 'role', 'grade_label', 'grade_slug', 'avatar', 'bio', 'last_seen_at'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'last_seen_at' => 'datetime',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isStudent(): bool
    {
        return $this->role === 'student';
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/u', trim((string) $this->name)) ?: [];

        return mb_substr($parts[0] ?? 'ط', 0, 1).(isset($parts[1]) ? mb_substr($parts[1], 0, 1) : '');
    }

    public function completedLessons()
    {
        return $this->belongsToMany(Lesson::class, 'lesson_progress')
            ->withPivot('last_position', 'last_watched_at')
            ->withTimestamps();
    }

    /** Watch positions, kept apart from completion. */
    public function lessonViews()
    {
        return $this->hasMany(LessonView::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function activeEnrollments()
    {
        return $this->enrollments()->where('status', 'active');
    }

    public function grade()
    {
        return $this->grade_slug ? Grade::where('slug', $this->grade_slug)->first() : null;
    }

    /** Every grade the student can currently open content for. */
    public function accessibleGradeIds(): array
    {
        $ids = [];

        if ($grade = $this->grade()) {
            $ids[] = $grade->id;
        }

        foreach ($this->activeEnrollments()->with('package')->get() as $enrollment) {
            if ($enrollment->grade_id) {
                $ids[] = $enrollment->grade_id;
            }
            if ($enrollment->package && $enrollment->package->gradeSlugs()) {
                $ids = array_merge($ids, Grade::whereIn('slug', $enrollment->package->gradeSlugs())->pluck('id')->all());
            }
        }

        return array_values(array_unique($ids));
    }

    /** True when the student may open a paid lesson. */
    public function canAccessLesson(Lesson $lesson): bool
    {
        if ($this->isAdmin() || $lesson->is_free) {
            return true;
        }

        $gradeId = $lesson->unit?->grade_id;

        return $gradeId !== null && in_array($gradeId, $this->accessibleGradeIds(), true);
    }

    public function submissions()
    {
        return $this->hasMany(AssignmentSubmission::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function quizAttempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function hasActivePackage(): bool
    {
        return $this->activeEnrollments()->whereNotNull('package_id')->exists();
    }
}
