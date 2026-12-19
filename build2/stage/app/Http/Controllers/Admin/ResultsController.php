<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssignmentSubmission;
use App\Models\QuizAttempt;
use Illuminate\View\View;

class ResultsController extends Controller
{
    public function index(): View
    {
        return view('admin.results', [
            'submissions' => AssignmentSubmission::with(['user', 'assignment'])->latest('submitted_at')->limit(50)->get(),
            'attempts' => QuizAttempt::with(['user', 'quiz'])->whereNotNull('finished_at')->latest('finished_at')->limit(50)->get(),
            'ungraded' => AssignmentSubmission::whereNull('graded_at')->count(),
        ]);
    }
}
