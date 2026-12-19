<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('student.profile', [
            'user' => $request->user(),
            'grades' => Grade::orderBy('position')->get(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:80'],
            'email' => ['nullable', 'email', 'max:120', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'regex:/^01[0-9]{9}$/', Rule::unique('users', 'phone')->ignore($user->id)],
            'grade_slug' => ['required', 'string', 'exists:grades,slug'],
            'bio' => ['nullable', 'string', 'max:300'],
        ], [], ['name' => 'الاسم', 'phone' => 'الموبايل', 'grade_slug' => 'الصف', 'email' => 'الإيميل']);

        $grade = Grade::where('slug', $data['grade_slug'])->firstOrFail();

        $user->update([
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'],
            'grade_slug' => $grade->slug,
            'grade_label' => $grade->name,
            'bio' => $data['bio'] ?? null,
        ]);

        return back()->with('status', 'بياناتك اتحفظت.');
    }

    public function password(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [], ['current_password' => 'الباسورد الحالي', 'password' => 'الباسورد الجديد']);

        if (! Hash::check($data['current_password'], $request->user()->password)) {
            return back()->withErrors(['current_password' => 'الباسورد الحالي غلط.']);
        }

        $request->user()->update(['password' => $data['password']]);

        return back()->with('status', 'الباسورد اتغير.');
    }
}
