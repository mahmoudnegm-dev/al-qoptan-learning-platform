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
        $grades = Grade::with(['stage', 'units.lessons.resources'])->orderBy('position')->get();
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

    public function storeResource(Request $request, Lesson $lesson): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'type' => ['required', 'in:file,pdf,video,link'],
            'url' => ['required', 'url', 'max:500'],
        ], [], ['title' => 'اسم المورد', 'url' => 'اللينك']);

        $lesson->resources()->create($data);

        return back()->with('status', 'المورد اتضاف.');
    }

    public function destroyResource(\App\Models\LessonResource $resource): RedirectResponse
    {
        $resource->delete();

        return back()->with('status', 'المورد اتحذف.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'unit_id' => ['required', 'integer', 'exists:units,id'],
            'title' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:400'],
            'image' => ['nullable', 'string', 'max:255'],
            'duration_minutes' => ['nullable', 'integer', 'min:0', 'max:600'],
            'objectives' => ['nullable', 'string', 'max:2000'],
            'is_published' => ['nullable', 'boolean'],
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

        // A checkbox that is missing from the request must not silently flip the
        // lesson to "paid" or "unpublished"; only touch the flag when it is sent.
        if ($request->has('is_free')) {
            $data['is_free'] = $request->boolean('is_free');
        }
        if ($request->has('is_published')) {
            $data['is_published'] = $request->boolean('is_published');
        }
        $data['duration_minutes'] = $data['duration_minutes'] ?? 0;

        foreach (['video_url', 'bank_url', 'answer_url', 'image', 'description'] as $nullable) {
            if (($data[$nullable] ?? null) === '') {
                $data[$nullable] = null;
            }
        }

        return $data;
    }
}
