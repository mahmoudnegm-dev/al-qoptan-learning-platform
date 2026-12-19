<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Package;
use App\Notifications\SiteNotice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    /**
     * Enrollment request. There is no online payment on this platform: the
     * request lands in the teacher's dashboard, he confirms it in person or on
     * WhatsApp, and only then does the student get access.
     */
    public function store(Request $request, Package $package): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'note' => ['nullable', 'string', 'max:300'],
        ]);

        $existing = Enrollment::where('user_id', $user->id)
            ->where('package_id', $package->id)
            ->whereIn('status', ['pending', 'active'])
            ->first();

        if ($existing) {
            return redirect()->route('packages.show', $package)
                ->with('status', $existing->status === 'active'
                    ? 'الباقة دي مفعّلة عندك بالفعل.'
                    : 'طلبك موجود وقيد المراجعة، المستر هيكلمك.');
        }

        Enrollment::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'grade_id' => $user->grade()?->id,
            'status' => 'pending',
            'amount' => $package->price,
            'note' => $data['note'] ?? null,
        ]);

        $user->notify(new SiteNotice(
            'طلب الاشتراك وصل',
            'طلبك في باقة «'.$package->title.'» قيد المراجعة. المستر هيكلمك على '.$user->phone.' لتأكيد الدفع والتفعيل.',
            route('packages.show', $package)
        ));

        return redirect()->route('packages.show', $package)->with('status', 'تم إرسال طلب الاشتراك. المستر هيكلمك لتأكيد الدفع والتفعيل.');
    }
}
