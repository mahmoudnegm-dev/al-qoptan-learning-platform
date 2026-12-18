<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'phone' => ['required', 'regex:/^01[0-9]{9}$/'],
            'password' => ['required', 'string'],
        ], [], ['phone' => 'رقم الموبايل', 'password' => 'الباسورد']);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'phone' => 'رقم الموبايل أو الباسورد غلط. اتأكد منهم تاني.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(
            Auth::user()->isAdmin() ? route('admin.dashboard') : route('student.dashboard')
        );
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:80'],
            'phone' => ['required', 'regex:/^01[0-9]{9}$/', 'unique:users,phone'],
            'grade_slug' => ['required', 'string', 'exists:grades,slug'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'phone.unique' => 'الرقم ده مسجل عندنا بالفعل — جرّب تدخل بيه.',
        ], [
            'name' => 'الاسم', 'phone' => 'رقم الموبايل', 'grade_slug' => 'الصف', 'password' => 'الباسورد',
        ]);

        $grade = Grade::where('slug', $data['grade_slug'])->firstOrFail();

        $user = User::create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'password' => $data['password'],
            'role' => 'student',
            'grade_slug' => $grade->slug,
            'grade_label' => $grade->name,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('student.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
