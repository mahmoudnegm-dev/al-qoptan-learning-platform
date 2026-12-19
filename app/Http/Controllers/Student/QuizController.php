<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $grade = $user->grade();
        $subjectIds = $grade ? $grade->subjects->pluck('id') : collect();

        return view('student.quizzes', [
            'quizzes' => Quiz::where('is_published', true)->whereIn('subject_id', $subjectIds)
                ->with('subject')->withCount('questions')->get(),
            'attempts' => $user->quizAttempts()->whereNotNull('finished_at')->get()->groupBy('quiz_id'),
        ]);
    }

    public function show(Request $request, Quiz $quiz): View
    {
        abort_unless($quiz->is_published, 404);
        $quiz->load(['questions' => fn ($q) => $q->orderBy('position'), 'subject']);

        session(['quiz_started_'.$quiz->id => session('quiz_started_'.$quiz->id) ?: now()->timestamp]);

        return view('student.quiz', [
            'quiz' => $quiz,
            'attempt' => $quiz->bestAttemptFor($request->user()),
        ]);
    }

    public function submit(Request $request, Quiz $quiz): RedirectResponse
    {
        abort_unless($quiz->is_published, 404);

        $quiz->load('questions');
        $answers = (array) $request->input('answers', []);

        $score = 0;
        $max = 0;
        $detail = [];

        foreach ($quiz->questions as $question) {
            $max += $question->points;
            $given = $answers[$question->id] ?? null;
            $correct = $given !== null && (int) $given === (int) $question->correct_index;
            if ($correct) {
                $score += $question->points;
            }
            $detail[$question->id] = ['given' => $given, 'correct' => $question->correct_index, 'ok' => $correct];
        }

        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => $request->user()->id,
            'started_at' => now()->setTimestamp((int) (session('quiz_started_'.$quiz->id) ?: now()->timestamp)),
            'finished_at' => now(),
            'score' => $score,
            'max_score' => $max,
            'answers' => $detail,
        ]);

        session()->forget('quiz_started_'.$quiz->id);

        return redirect()->route('student.quizzes.result', [$quiz, $attempt]);
    }

    public function result(Request $request, Quiz $quiz, QuizAttempt $attempt): View
    {
        abort_unless($attempt->user_id === $request->user()->id && $attempt->quiz_id === $quiz->id, 404);

        $quiz->load('questions');

        return view('student.quiz-result', [
            'quiz' => $quiz,
            'attempt' => $attempt,
        ]);
    }
}
