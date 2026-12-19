<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssignmentSubmission;
use App\Models\Booking;
use App\Models\Enrollment;
use App\Models\Grade;
use App\Models\HonorStudent;
use App\Models\Lesson;
use App\Models\Package;
use App\Models\PasswordResetRequest;
use App\Models\Review;
use App\Models\ScheduleSlot;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\Video;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'counts' => [
                'students' => User::where('role', 'student')->count(),
                'lessons' => Lesson::count(),
                'videos' => Video::count(),
                'bookings' => Booking::where('status', 'new')->count(),
                'testimonials' => Testimonial::where('is_approved', false)->count(),
                'pendingEnrollments' => Enrollment::where('status', 'pending')->count(),
                'ungraded' => AssignmentSubmission::whereNull('graded_at')->count(),
                'reviews' => Review::where('is_approved', false)->count(),
                'resetRequests' => PasswordResetRequest::where('status', 'pending')->count(),
            ],
            'recentBookings' => Booking::latest()->limit(6)->get(),
            'pendingTestimonials' => Testimonial::where('is_approved', false)->latest()->limit(5)->get(),
            'missingLinks' => Lesson::whereNull('video_url')->count(),
            'scheduleCount' => ScheduleSlot::count(),
            'grades' => Grade::with('stage')->withCount('units')->orderBy('position')->get(),
            'packages' => Package::count(),
            'honor' => HonorStudent::count(),
        ]);
    }
}
