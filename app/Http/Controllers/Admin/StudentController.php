<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $gradeSlug = (string) $request->query('grade');

        $students = User::where('role', 'student')
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('name', 'like', "%{$q}%")->orWhere('phone', 'like', "%{$q}%")))
            ->when($gradeSlug !== '' && $gradeSlug !== 'all', fn ($w) => $w->where('grade_slug', $gradeSlug))
            ->withCount('enrollments')
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.students', [
            'students' => $students,
            'grades' => Grade::orderBy('position')->get(),
            'q' => $q,
            'gradeSlug' => $gradeSlug,
        ]);
    }

    public function show(User $user): View
    {
        abort_unless($user->isStudent(), 404);

        return view('admin.student', [
            'student' => $user->load(['enrollments.package', 'submissions.assignment', 'quizAttempts.quiz']),
            'completed' => $user->completedLessons()->orderByDesc('lesson_progress.updated_at')->limit(20)->get(),
        ]);
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [], ['password' => 'الباسورد الجديد']);

        $user->update(['password' => $data['password']]);

        return back()->with('status', 'الباسورد اتغير لـ '.$user->name.'. بلّغه الباسورد الجديد.');
    }

    public function updateGrade(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate(['grade_slug' => ['required', 'exists:grades,slug']]);
        $grade = Grade::where('slug', $data['grade_slug'])->firstOrFail();

        $user->update(['grade_slug' => $grade->slug, 'grade_label' => $grade->name]);

        return back()->with('status', 'صف الطالب اتحدث.');
    }
}
