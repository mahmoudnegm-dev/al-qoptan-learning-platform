<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GradeController extends Controller
{
    public function index(): View
    {
        return view('admin.grades', [
            'grades' => Grade::with(['stage', 'units.lessons'])->orderBy('position')->get(),
        ]);
    }

    public function edit(Grade $grade): View
    {
        $grade->load(['stage', 'units.lessons']);

        return view('admin.grade-edit', ['grade' => $grade]);
    }

    public function update(Request $request, Grade $grade): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'badge' => ['nullable', 'string', 'max:80'],
            'tagline' => ['nullable', 'string', 'max:300'],
            'intro' => ['nullable', 'string', 'max:300'],
            'image' => ['nullable', 'string', 'max:255'],
            'position' => ['nullable', 'integer', 'min:0', 'max:999'],
        ], [], ['name' => 'اسم الصف']);

        $data['position'] = $data['position'] ?? 0;
        $grade->update($data);

        return back()->with('status', 'بيانات الصف اتحفظت.');
    }

    public function storeUnit(Request $request, Grade $grade): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'color' => ['required', 'in:blue,gold,green'],
        ], [], ['name' => 'اسم الوحدة']);

        $data['position'] = (int) $grade->units()->max('position') + 1;
        $grade->units()->create($data);

        return back()->with('status', 'الوحدة اتضافت.');
    }

    public function updateUnit(Request $request, Unit $unit): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'color' => ['required', 'in:blue,gold,green'],
            'position' => ['nullable', 'integer', 'min:0', 'max:999'],
        ], [], ['name' => 'اسم الوحدة']);

        $data['position'] = $data['position'] ?? 0;
        $unit->update($data);

        return back()->with('status', 'الوحدة اتحفظت.');
    }

    public function destroyUnit(Unit $unit): RedirectResponse
    {
        $grade = $unit->grade_id;
        $unit->delete();

        return redirect()->route('admin.grades.edit', $grade)->with('status', 'الوحدة اتحذفت مع دروسها.');
    }
}
