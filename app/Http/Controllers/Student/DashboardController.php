<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Lesson;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $grade = $user->grade_slug ? Grade::where('slug', $user->grade_slug)->with('units.lessons')->first() : null;

        $completed = $user->completedLessons()->pluck('lessons.id');
        $total = $grade ? $grade->units->flatMap->lessons->count() : 0;
        $done = $grade ? $grade->units->flatMap->lessons->whereIn('id', $completed)->count() : 0;

        return view('student.dashboard', [
            'grade' => $grade,
            'completed' => $completed,
            'total' => $total,
            'done' => $done,
            'percent' => $total > 0 ? (int) round($done / $total * 100) : 0,
        ]);
    }

    public function toggleLesson(Request $request, Lesson $lesson): RedirectResponse
    {
        $user = $request->user();

        $existing = $user->completedLessons()->where('lessons.id', $lesson->id)->exists();

        if ($existing) {
            $user->completedLessons()->detach($lesson->id);
        } else {
            $user->completedLessons()->attach($lesson->id);
        }

        return back()->with('status', $existing ? 'اتشال من المكتمل.' : 'تمام! اتسجل كمكتمل.');
    }
}
