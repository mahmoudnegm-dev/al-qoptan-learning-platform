<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\Grade;
use App\Models\Quiz;
use App\Models\ScheduleSlot;
use App\Support\Learning;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $grade = $user->grade();
        $grade?->load(['subjects', 'units.lessons']);

        $progress = $grade ? Learning::forGrade($user, $grade) : ['total' => 0, 'done' => 0, 'percent' => 0];
        $completed = Learning::completedIds($user);
        $resume = Learning::resumeLesson($user);

        $subjectIds = $grade ? $grade->subjects->pluck('id') : collect();

        $assignments = Assignment::where('is_published', true)
            ->where(fn ($q) => $q->where('grade_id', $grade?->id)->orWhereIn('subject_id', $subjectIds))
            ->orderByRaw('due_at IS NULL, due_at')
            ->limit(4)->get();

        $quizzes = Quiz::where('is_published', true)->whereIn('subject_id', $subjectIds)->latest()->limit(4)->get();

        $announcements = Announcement::live()
            ->where(fn ($q) => $q->whereNull('grade_id')->orWhere('grade_id', $grade?->id))
            ->orderByDesc('is_pinned')->latest('published_at')->limit(4)->get();

        return view('student.dashboard', [
            'grade' => $grade,
            'progress' => $progress,
            'total' => $progress['total'],
            'done' => $progress['done'],
            'percent' => $progress['percent'],
            'completed' => $completed,
            'resume' => $resume,
            'nextLessons' => $grade
                ? $grade->units->flatMap->lessons->whereNotIn('id', $completed)->take(3)
                : collect(),
            'recent' => $user->completedLessons()->orderByDesc('lesson_progress.updated_at')->limit(4)->get(),
            'enrollments' => $user->enrollments()->with('package')->latest()->get(),
            'assignments' => $assignments,
            'quizzes' => $quizzes,
            'announcements' => $announcements,
            'schedule' => $grade ? ScheduleSlot::where('grade_label', $grade->name)->orderBy('position')->get() : collect(),
            'notifications' => $user->notifications()->limit(4)->get(),
            'submittedIds' => $user->submissions()->pluck('assignment_id')->all(),
        ]);
    }

    public function courses(Request $request): View
    {
        $user = $request->user();
        $grade = $user->grade();
        $grade?->load(['subjects', 'units.lessons']);

        return view('student.courses', [
            'grade' => $grade,
            'subjects' => $grade ? $grade->subjects : collect(),
            'completed' => Learning::completedIds($user),
            'progress' => $grade ? Learning::forGrade($user, $grade) : ['total' => 0, 'done' => 0, 'percent' => 0],
        ]);
    }

    public function toggleLesson(Request $request, \App\Models\Lesson $lesson): RedirectResponse
    {
        $user = $request->user();

        $existing = $user->completedLessons()->where('lessons.id', $lesson->id)->exists();

        if ($existing) {
            $user->completedLessons()->detach($lesson->id);
        } else {
            $user->completedLessons()->attach($lesson->id, ['last_watched_at' => now()]);
        }

        if ($request->wantsJson()) {
            return response()->json(['done' => ! $existing]);
        }

        return back()->with('status', $existing ? 'اتشال من المكتمل.' : 'تمام! اتسجل كمكتمل.');
    }

    /** Saves the player position so the student can resume later. */
    public function progress(Request $request, \App\Models\Lesson $lesson)
    {
        $data = $request->validate(['position' => ['required', 'integer', 'min:0', 'max:86400']]);
        $user = $request->user();

        \App\Models\LessonView::updateOrCreate(
            ['user_id' => $user->id, 'lesson_id' => $lesson->id],
            ['position' => $data['position']]
        );

        return response()->json(['ok' => true]);
    }
}
