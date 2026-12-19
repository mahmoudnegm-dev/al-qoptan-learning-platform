<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PasswordResetRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Phone-first recovery. Students sign up with a phone number, not an email, so
 * instead of an emailed reset link the request lands in the teacher's dashboard
 * and he sets a new password and passes it on.
 */
class PasswordResetController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'phone' => ['required', 'regex:/^01[0-9]{9}$/'],
        ], [], ['phone' => 'رقم الموبايل']);

        $user = User::where('phone', $data['phone'])->first();

        if ($user) {
            PasswordResetRequest::firstOrCreate(
                ['user_id' => $user->id, 'status' => 'pending'],
                ['phone' => $user->phone]
            );
        }

        return redirect()->route('password.sent', ['phone' => $data['phone']]);
    }

    public function sent(Request $request): View
    {
        return view('auth.forgot-sent', ['phone' => (string) $request->query('phone')]);
    }
}
