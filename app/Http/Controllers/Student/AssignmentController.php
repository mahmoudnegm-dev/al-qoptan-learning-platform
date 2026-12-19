<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AssignmentController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $grade = $user->grade();
        $subjectIds = $grade ? $grade->subjects->pluck('id') : collect();

        $assignments = Assignment::where('is_published', true)
            ->where(fn ($q) => $q->where('grade_id', $grade?->id)->orWhereIn('subject_id', $subjectIds))
            ->with('subject')
            ->orderByRaw('due_at IS NULL, due_at')
            ->get();

        return view('student.assignments', [
            'assignments' => $assignments,
            'submissions' => $user->submissions()->get()->keyBy('assignment_id'),
        ]);
    }

    public function show(Request $request, Assignment $assignment): View
    {
        abort_unless($assignment->is_published, 404);
        $submission = $assignment->submissionFor($request->user());

        return view('student.assignment', [
            'assignment' => $assignment->load('subject', 'lesson'),
            'submission' => $submission,
        ]);
    }

    public function submit(Request $request, Assignment $assignment): RedirectResponse
    {
        abort_unless($assignment->is_published, 404);

        $data = $request->validate([
            'content' => ['required', 'string', 'min:10', 'max:5000'],
            'link' => ['nullable', 'url', 'max:500'],
        ], [], ['content' => 'إجابتك', 'link' => 'اللينك']);

        $existing = $assignment->submissionFor($request->user());

        if ($existing && $existing->graded_at) {
            return back()->withErrors(['content' => 'الواجب ده اتصحح خلاص، مش هينفع تعدله.']);
        }

        AssignmentSubmission::updateOrCreate(
            ['assignment_id' => $assignment->id, 'user_id' => $request->user()->id],
            [
                'content' => $data['content'],
                'link' => $data['link'] ?? null,
                'submitted_at' => now(),
            ]
        );

        return back()->with('status', 'تم تسليم الواجب. المستر هيراجعه ويحط الدرجة.');
    }
}
