<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\HonorStudent;
use App\Models\Package;
use Illuminate\View\View;

class GradeController extends Controller
{
    public function show(Grade $grade): View
    {
        $grade->load(['stage', 'units.lessons']);

        $lessons = $grade->units->flatMap->lessons;
        $completed = auth()->check()
            ? auth()->user()->completedLessons()->pluck('lessons.id')
            : collect();

        return view('site.grade', [
            'grade' => $grade,
            'lessonCount' => $lessons->count(),
            'readyCount' => $lessons->filter(fn ($l) => filled($l->video_url))->count(),
            'packages' => Package::orderBy('position')->get(),
            'honor' => HonorStudent::orderBy('position')->limit(3)->get(),
            'completed' => $completed,
        ]);
    }
}
