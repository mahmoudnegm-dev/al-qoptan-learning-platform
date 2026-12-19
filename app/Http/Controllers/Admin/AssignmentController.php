<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Grade;
use App\Models\Subject;
use App\Notifications\SiteNotice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AssignmentController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.assignments', [
            'assignments' => Assignment::with(['subject.grade'])->withCount('submissions')->latest()->get(),
            'subjects' => Subject::with('grade')->orderBy('grade_id')->get(),
            'grades' => Grade::orderBy('position')->get(),
            'editing' => $request->filled('edit') ? Assignment::find($request->integer('edit')) : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Assignment::create($this->validated($request));

        return back()->with('status', 'الواجب اتحفظ.');
    }

    public function update(Request $request, Assignment $assignment): RedirectResponse
    {
        $assignment->update($this->validated($request));

        return redirect()->route('admin.assignments.index')->with('status', 'الواجب اتحفظ.');
    }

    public function destroy(Assignment $assignment): RedirectResponse
    {
        $assignment->delete();

        return back()->with('status', 'الواجب اتحذف.');
    }

    public function submissions(Assignment $assignment): View
    {
        return view('admin.submissions', [
            'assignment' => $assignment->load('subject'),
            'submissions' => $assignment->submissions()->with('user')->latest('submitted_at')->get(),
        ]);
    }

    public function grade(Request $request, AssignmentSubmission $submission): RedirectResponse
    {
        $data = $request->validate([
            'score' => ['required', 'integer', 'min:0', 'max:'.$submission->assignment->max_score],
            'feedback' => ['nullable', 'string', 'max:1000'],
        ], [], ['score' => 'الدرجة', 'feedback' => 'الملاحظات']);

        $submission->update([
            'score' => $data['score'],
            'feedback' => $data['feedback'] ?? null,
            'graded_at' => now(),
        ]);

        $submission->user?->notify(new SiteNotice(
            'واجبك اتصحح',
            '«'.$submission->assignment->title.'» — الدرجة '.$data['score'].' من '.$submission->assignment->max_score,
            route('student.results')
        ));

        return back()->with('status', 'الدرجة اتحفظت.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'instructions' => ['nullable', 'string', 'max:3000'],
            'subject_id' => ['nullable', 'integer', 'exists:subjects,id'],
            'grade_id' => ['nullable', 'integer', 'exists:grades,id'],
            'due_at' => ['nullable', 'date'],
            'max_score' => ['nullable', 'integer', 'min:1', 'max:100'],
            'is_published' => ['nullable', 'boolean'],
        ], [], ['title' => 'عنوان الواجب', 'due_at' => 'آخر ميعاد']);

        $data['is_published'] = $request->boolean('is_published');
        $data['max_score'] = $data['max_score'] ?? 10;
        $data['subject_id'] = $data['subject_id'] ?: null;
        $data['grade_id'] = $data['grade_id'] ?: null;

        if ($data['subject_id'] && ! $data['grade_id']) {
            $data['grade_id'] = Subject::find($data['subject_id'])?->grade_id;
        }

        return $data;
    }
}
