<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VideoController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        $videos = Video::query()
            ->when($q !== '', fn ($w) => $w->where('title', 'like', "%{$q}%")->orWhere('grade_label', 'like', "%{$q}%"))
            ->orderBy('position')
            ->get();

        return view('site.videos', ['videos' => $videos, 'q' => $q]);
    }
}
