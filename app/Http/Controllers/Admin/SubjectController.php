<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubjectController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.subjects', [
            'subjects' => Subject::with('grade')->withCount('units')->orderBy('grade_id')->orderBy('position')->get(),
            'grades' => Grade::orderBy('position')->get(),
            'editing' => $request->filled('edit') ? Subject::find($request->integer('edit')) : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['position'] = (int) Subject::where('grade_id', $data['grade_id'])->max('position') + 1;
        Subject::create($data);

        return back()->with('status', 'المادة اتضافت.');
    }

    public function update(Request $request, Subject $subject): RedirectResponse
    {
        $subject->update($this->validated($request));

        return redirect()->route('admin.subjects.index')->with('status', 'المادة اتحفظت.');
    }

    public function destroy(Subject $subject): RedirectResponse
    {
        $subject->delete();

        return back()->with('status', 'المادة اتحذفت.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'grade_id' => ['required', 'integer', 'exists:grades,id'],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
            'icon' => ['nullable', 'string', 'max:40'],
            'color' => ['nullable', 'in:cyan,gold,green,rose'],
            'position' => ['nullable', 'integer', 'min:0', 'max:999'],
        ], [], ['grade_id' => 'الصف', 'name' => 'اسم المادة']);

        $data['icon'] = $data['icon'] ?: 'book';
        $data['color'] = $data['color'] ?: 'cyan';

        return $data;
    }
}
