<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Grade;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.announcements', [
            'announcements' => Announcement::with('grade')->latest()->get(),
            'grades' => Grade::orderBy('position')->get(),
            'editing' => $request->filled('edit') ? Announcement::find($request->integer('edit')) : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Announcement::create($this->validated($request) + ['published_at' => now()]);

        return back()->with('status', 'الإعلان اتنشر.');
    }

    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $data = $this->validated($request);
        $announcement->update($data);

        return redirect()->route('admin.announcements.index')->with('status', 'الإعلان اتحفظ.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return back()->with('status', 'الإعلان اتحذف.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string', 'max:2000'],
            'grade_id' => ['nullable', 'integer', 'exists:grades,id'],
            'is_pinned' => ['nullable', 'boolean'],
        ], [], ['title' => 'العنوان', 'body' => 'نص الإعلان']);

        $data['is_pinned'] = $request->boolean('is_pinned');
        $data['grade_id'] = $data['grade_id'] ?: null;

        return $data;
    }
}
