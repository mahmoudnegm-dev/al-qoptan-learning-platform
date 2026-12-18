<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\HonorStudent;
use App\Models\Package;
use App\Models\ScheduleSlot;
use App\Models\Testimonial;
use App\Models\Video;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function home(): View
    {
        return view('site.home', [
            'videos' => Video::where('is_featured', true)->orderBy('position')->get(),
            'packages' => Package::orderBy('position')->get(),
            'honor' => HonorStudent::orderBy('position')->get(),
            'schedule' => ScheduleSlot::orderBy('position')->get(),
            'testimonials' => Testimonial::where('is_approved', true)->latest()->limit(6)->get(),
        ]);
    }

    public function videos(): View
    {
        return view('site.videos', [
            'videos' => Video::orderBy('position')->get(),
        ]);
    }
}
