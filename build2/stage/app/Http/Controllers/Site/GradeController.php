<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Package;
use App\Models\Stage;
use App\Support\Learning;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GradeController extends Controller
{
    public function index(Request $request): View
    {
        $stageSlug = $request->query('stage');

        return view('site.grades', [
            'stages' => Stage::with(['grades' => fn ($q) => $q->withCount('units')])->orderBy('position')->get(),
            'activeStage' => $stageSlug,
        ]);
    }

    public function show(Grade $grade): View
    {
        $grade->load(['stage', 'subjects', 'units.lessons']);

        $user = auth()->user();
        $progress = Learning::forGrade($user, $grade);
        $completed = Learning::completedIds($user);

        return view('site.grade', [
            'grade' => $grade,
            'lessonCount' => $progress['total'],
            'readyCount' => $grade->units->flatMap->lessons->filter(fn ($l) => $l->hasVideo())->count(),
            'packages' => Package::active()->orderBy('position')->get(),
            'honor' => \App\Models\HonorStudent::orderBy('position')->limit(3)->get(),
            'completed' => $completed,
            'progress' => $progress,
        ]);
    }
}
