<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Subject $subject): RedirectResponse
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:600'],
        ], [], ['rating' => 'التقييم', 'comment' => 'تعليقك']);

        Review::updateOrCreate(
            ['user_id' => $request->user()->id, 'subject_id' => $subject->id],
            ['rating' => $data['rating'], 'comment' => $data['comment'] ?? null, 'is_approved' => false]
        );

        return back()->with('status', 'شكراً! تقييمك هيظهر بعد مراجعة المستر.');
    }
}
