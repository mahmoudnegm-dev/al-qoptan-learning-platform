<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(): View
    {
        return view('admin.testimonials', [
            'pending' => Testimonial::where('is_approved', false)->latest()->get(),
            'approved' => Testimonial::where('is_approved', true)->latest()->get(),
        ]);
    }

    public function toggle(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->update(['is_approved' => ! $testimonial->is_approved]);

        return back()->with('status', $testimonial->is_approved ? 'الانطباع اتنشر.' : 'الانطباع اتخبّى.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->delete();

        return back()->with('status', 'الانطباع اتحذف.');
    }
}
