<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Support\Learning;
use Illuminate\View\View;

class LessonController extends Controller
{
    public function show(Lesson $lesson): View
    {
        $lesson->load(['unit.grade.stage', 'unit.subject', 'resources']);
        $user = auth()->user();

        abort_unless($lesson->is_published, 404);

        return view('site.lesson', [
            'lesson' => $lesson,
            'canAccess' => $user ? $user->canAccessLesson($lesson) : $lesson->is_free,
            'done' => $lesson->isDoneBy($user),
            'pivot' => $lesson->progressFor($user),
            'resumePosition' => $lesson->resumePosition($user),
            'siblings' => Learning::siblings($lesson),
            'quizzes' => $lesson->quizzes()->where('is_published', true)->get(),
            'assignments' => $lesson->assignments()->where('is_published', true)->get(),
            'progress' => $lesson->unit?->grade ? Learning::forGrade($user, $lesson->unit->grade) : null,
        ]);
    }
}
