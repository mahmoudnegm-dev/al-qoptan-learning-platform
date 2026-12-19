<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.quizzes', [
            'quizzes' => Quiz::with('subject.grade')->withCount('questions', 'attempts')->latest()->get(),
            'subjects' => Subject::with('grade')->orderBy('grade_id')->get(),
            'editing' => $request->filled('edit') ? Quiz::find($request->integer('edit')) : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $quiz = Quiz::create($this->validated($request));

        return redirect()->route('admin.quizzes.questions', $quiz)->with('status', 'الاختبار اتعمل. ضيف الأسئلة دلوقتي.');
    }

    public function update(Request $request, Quiz $quiz): RedirectResponse
    {
        $quiz->update($this->validated($request));

        return redirect()->route('admin.quizzes.index')->with('status', 'الاختبار اتحفظ.');
    }

    public function destroy(Quiz $quiz): RedirectResponse
    {
        $quiz->delete();

        return back()->with('status', 'الاختبار اتحذف.');
    }

    public function questions(Quiz $quiz): View
    {
        return view('admin.quiz-questions', [
            'quiz' => $quiz->load(['questions' => fn ($q) => $q->orderBy('position'), 'subject']),
        ]);
    }

    public function storeQuestion(Request $request, Quiz $quiz): RedirectResponse
    {
        $data = $this->validatedQuestion($request);
        $data['position'] = (int) $quiz->questions()->max('position') + 1;
        $quiz->questions()->create($data);

        return back()->with('status', 'السؤال اتضاف.');
    }

    public function updateQuestion(Request $request, QuizQuestion $question): RedirectResponse
    {
        $question->update($this->validatedQuestion($request));

        return back()->with('status', 'السؤال اتحفظ.');
    }

    public function destroyQuestion(QuizQuestion $question): RedirectResponse
    {
        $question->delete();

        return back()->with('status', 'السؤال اتحذف.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:500'],
            'subject_id' => ['nullable', 'integer', 'exists:subjects,id'],
            'duration_minutes' => ['nullable', 'integer', 'min:1', 'max:180'],
            'pass_score' => ['nullable', 'integer', 'min:1', 'max:100'],
            'is_published' => ['nullable', 'boolean'],
        ], [], ['title' => 'عنوان الاختبار']);

        $data['is_published'] = $request->boolean('is_published');
        $data['duration_minutes'] = $data['duration_minutes'] ?? 10;
        $data['pass_score'] = $data['pass_score'] ?? 50;
        $data['subject_id'] = $data['subject_id'] ?: null;

        return $data;
    }

    private function validatedQuestion(Request $request): array
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'max:500'],
            'options' => ['required', 'array', 'min:2'],
            'options.*' => ['nullable', 'string', 'max:200'],
            'correct_index' => ['required', 'integer', 'min:0', 'max:5'],
            'points' => ['nullable', 'integer', 'min:1', 'max:10'],
        ], [], ['question' => 'نص السؤال', 'options' => 'الاختيارات']);

        $data['options'] = array_values(array_filter(array_map('trim', $data['options']), fn ($o) => $o !== ''));
        $data['points'] = $data['points'] ?? 1;

        if (count($data['options']) < 2) {
            abort(redirect()->back()->withErrors(['options' => 'لازم اختيارين على الأقل.'])->withInput());
        }

        if ($data['correct_index'] > count($data['options']) - 1) {
            $data['correct_index'] = 0;
        }

        return $data;
    }
}
