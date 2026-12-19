<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Subject;
use App\Support\Learning;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $gradeSlug = (string) $request->query('grade');
        $sort = (string) $request->query('sort', 'recommended');

        $query = Subject::query()->with('grade.stage');

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%")
                    ->orWhereHas('grade', fn ($g) => $g->where('name', 'like', "%{$q}%"));
            });
        }

        if ($gradeSlug !== '' && $gradeSlug !== 'all') {
            $query->whereHas('grade', fn ($g) => $g->where('slug', $gradeSlug));
        }

        $subjects = match ($sort) {
            'az' => $query->orderBy('name')->get(),
            'grade' => $query->join('grades', 'grades.id', '=', 'subjects.grade_id')
                ->orderBy('grades.position')->select('subjects.*')->get(),
            default => $query->orderBy('grade_id')->orderBy('position')->get(),
        };

        return view('site.courses', [
            'subjects' => $subjects,
            'q' => $q,
            'gradeSlug' => $gradeSlug,
            'sort' => $sort,
            'grades' => Grade::orderBy('position')->get(),
        ]);
    }

    public function show(Subject $subject): View
    {
        $subject->load(['grade.stage', 'units.lessons', 'reviews.user']);

        $user = auth()->user();

        return view('site.subject', [
            'subject' => $subject,
            'units' => $subject->units,
            'progress' => Learning::forSubject($user, $subject),
            'completed' => Learning::completedIds($user),
            'reviews' => $subject->reviews()->with('user')->latest()->limit(8)->get(),
            'myReview' => $user ? $subject->reviews()->where('user_id', $user->id)->first() : null,
            'related' => Subject::where('grade_id', $subject->grade_id)->where('id', '!=', $subject->id)->get(),
        ]);
    }
}
