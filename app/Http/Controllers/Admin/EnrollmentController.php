<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Notifications\SiteNotice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', 'pending');

        return view('admin.enrollments', [
            'enrollments' => Enrollment::with(['user', 'package', 'grade'])
                ->when($status !== 'all', fn ($w) => $w->where('status', $status))
                ->latest()->get(),
            'status' => $status,
            'counts' => [
                'all' => Enrollment::count(),
                'pending' => Enrollment::where('status', 'pending')->count(),
                'active' => Enrollment::where('status', 'active')->count(),
                'expired' => Enrollment::where('status', 'expired')->count(),
                'rejected' => Enrollment::where('status', 'rejected')->count(),
            ],
        ]);
    }

    public function update(Request $request, Enrollment $enrollment): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,active,expired,rejected'],
            'note' => ['nullable', 'string', 'max:300'],
        ]);

        $enrollment->update([
            'status' => $data['status'],
            'note' => $data['note'] ?? $enrollment->note,
            'approved_at' => $data['status'] === 'active' ? ($enrollment->approved_at ?? now()) : $enrollment->approved_at,
            'expires_at' => $data['status'] === 'active' && $enrollment->package?->access_days
                ? now()->addDays($enrollment->package->access_days)
                : $enrollment->expires_at,
        ]);

        $messages = [
            'active' => ['اشتراكك اتفعّل', 'باقة «'.($enrollment->package?->title ?? 'المنصة').'» اتفعّلت على حسابك. ابدأ من لوحتك.'],
            'rejected' => ['طلب الاشتراك', 'طلب اشتراكك محتاج مراجعة. كلم المستر على الواتساب.'],
            'expired' => ['انتهاء الاشتراك', 'اشتراكك في «'.($enrollment->package?->title ?? 'المنصة').'» انتهى. جدد من صفحة الباقات.'],
            'pending' => ['طلب الاشتراك', 'طلبك رجع لقيد المراجعة.'],
        ];

        if (isset($messages[$data['status']])) {
            [$title, $body] = $messages[$data['status']];
            $enrollment->user?->notify(new SiteNotice($title, $body, route('student.dashboard')));
        }

        return back()->with('status', 'حالة الاشتراك اتحدثت.');
    }
}
