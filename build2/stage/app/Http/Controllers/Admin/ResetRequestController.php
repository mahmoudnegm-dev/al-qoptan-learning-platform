<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PasswordResetRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResetRequestController extends Controller
{
    public function index(): View
    {
        return view('admin.reset-requests', [
            'requests' => PasswordResetRequest::with('user')->latest()->get(),
        ]);
    }

    public function handle(Request $request, PasswordResetRequest $resetRequest): RedirectResponse
    {
        $data = $request->validate([
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [], ['password' => 'الباسورد الجديد']);

        $resetRequest->user?->update(['password' => $data['password']]);
        $resetRequest->update(['status' => 'done', 'handled_at' => now()]);

        return back()->with('status', 'الباسورد اتغير. بلّغ الطالب بالباسورد الجديد على الواتساب.');
    }

    public function dismiss(PasswordResetRequest $resetRequest): RedirectResponse
    {
        $resetRequest->update(['status' => 'dismissed', 'handled_at' => now()]);

        return back()->with('status', 'الطلب اتقفل.');
    }
}
