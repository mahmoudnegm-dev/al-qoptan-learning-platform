<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(): View
    {
        return view('admin.reviews', [
            'pending' => Review::with(['user', 'subject'])->where('is_approved', false)->latest()->get(),
            'approved' => Review::with(['user', 'subject'])->where('is_approved', true)->latest()->get(),
        ]);
    }

    public function toggle(Review $review): RedirectResponse
    {
        $review->update(['is_approved' => ! $review->is_approved]);

        return back()->with('status', $review->is_approved ? 'التقييم اتنشر.' : 'التقييم اتخبّى.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return back()->with('status', 'التقييم اتحذف.');
    }
}
