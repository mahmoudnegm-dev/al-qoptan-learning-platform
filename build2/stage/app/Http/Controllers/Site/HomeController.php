<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Grade;
use App\Models\HonorStudent;
use App\Models\Package;
use App\Models\Review;
use App\Models\ScheduleSlot;
use App\Models\Subject;
use App\Models\Testimonial;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function home(Request $request): View
    {
        return view('site.home', [
            'videos' => Video::where('is_featured', true)->orderBy('position')->get(),
            'packages' => Package::active()->orderBy('position')->get(),
            'honor' => HonorStudent::orderBy('position')->get(),
            'schedule' => ScheduleSlot::orderBy('position')->get(),
            'testimonials' => Testimonial::where('is_approved', true)->latest()->limit(6)->get(),
            'subjects' => Subject::with('grade')->orderBy('position')->limit(6)->get(),
            'announcements' => Announcement::live()->orderByDesc('is_pinned')->latest('published_at')->limit(3)->get(),
            'reviewsCount' => Review::where('is_approved', true)->count(),
            'reviewsAvg' => Review::where('is_approved', true)->avg('rating'),
            'gradesCount' => Grade::count(),
            'lessonsCount' => \App\Models\Lesson::count(),
        ]);
    }

    public function about(): View
    {
        return view('site.about', [
            'honor' => HonorStudent::orderBy('position')->get(),
            'testimonials' => Testimonial::where('is_approved', true)->latest()->limit(6)->get(),
        ]);
    }

    public function faq(): View
    {
        return view('site.faq', [
            'packages' => Package::active()->orderBy('position')->get(),
        ]);
    }

    public function contact(): View
    {
        return view('site.contact', [
            'schedule' => ScheduleSlot::orderBy('position')->get(),
        ]);
    }
}
