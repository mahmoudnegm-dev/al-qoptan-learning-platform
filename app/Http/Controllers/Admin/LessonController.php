<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Lesson;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LessonController extends Controller
{
    public function index(Request $request): View
    {
        $grades = Grade::with(['stage', 'units.lessons'])->orderBy('position')->get();
        $grade = $grades->firstWhere('slug', $request->query('grade')) ?? $grades->first();

        return view('admin.lessons', [
            'grades' => $grades,
            'grade' => $grade,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['position'] = (int) Unit::findOrFail($data['unit_id'])->lessons()->max('position') + 1;
        Lesson::create($data);

        return back()->with('status', 'الدرس اتضاف.');
    }

    public function update(Request $request, Lesson $lesson): RedirectResponse
    {
        $data = $this->validated($request);
        $lesson->update($data);

        return back()->with('status', 'الدرس اتحفظ.');
    }

    public function destroy(Lesson $lesson): RedirectResponse
    {
        $lesson->delete();

        return back()->with('status', 'الدرس اتحذف.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'unit_id' => ['required', 'integer', 'exists:units,id'],
            'title' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:400'],
            'image' => ['nullable', 'string', 'max:255'],
            'video_url' => ['nullable', 'url', 'max:255'],
            'bank_url' => ['nullable', 'url', 'max:255'],
            'answer_url' => ['nullable', 'url', 'max:255'],
            'is_free' => ['nullable', 'boolean'],
        ], [], [
            'unit_id' => 'الوحدة',
            'title' => 'عنوان الدرس',
            'video_url' => 'لينك فيديو الشرح',
            'bank_url' => 'لينك بنك الأسئلة',
            'answer_url' => 'لينك نموذج الإجابة',
        ]);

        $data['is_free'] = $request->boolean('is_free');

        foreach (['video_url', 'bank_url', 'answer_url', 'image', 'description'] as $nullable) {
            if (($data[$nullable] ?? null) === '') {
                $data[$nullable] = null;
            }
        }

        return $data;
    }
}
