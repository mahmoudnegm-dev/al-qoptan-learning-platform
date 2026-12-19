<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResultsController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('student.results', [
            'submissions' => $user->submissions()->with('assignment.subject')->latest('submitted_at')->get(),
            'attempts' => $user->quizAttempts()->whereNotNull('finished_at')->with('quiz.subject')->latest('finished_at')->get(),
        ]);
    }
}
