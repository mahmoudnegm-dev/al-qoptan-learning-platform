<?php

namespace App\Providers;

use App\Models\Setting;
use App\Models\Stage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            static $shared = null;

            if ($shared === null) {
                try {
                    $stages = Stage::with(['grades' => fn ($q) => $q->orderBy('position')])
                        ->orderBy('position')->get();

                    // Two aggregate queries instead of loading every lesson row
                    // just to print the counts in the navigation and cards.
                    $unitCounts = DB::table('units')->select('grade_id', DB::raw('count(*) as c'))
                        ->groupBy('grade_id')->pluck('c', 'grade_id');
                    $lessonCounts = DB::table('lessons')
                        ->join('units', 'units.id', '=', 'lessons.unit_id')
                        ->select('units.grade_id', DB::raw('count(*) as c'))
                        ->groupBy('units.grade_id')->pluck('c', 'grade_id');

                    foreach ($stages as $stage) {
                        foreach ($stage->grades as $grade) {
                            $grade->units_count = (int) ($unitCounts[$grade->id] ?? 0);
                            $grade->lessons_count = (int) ($lessonCounts[$grade->id] ?? 0);
                        }
                    }

                    $shared = [
                        'siteSettings' => Setting::all_cached(),
                        'navStages' => $stages,
                    ];
                } catch (\Throwable $e) {
                    // Before the first migration there is no schema yet.
                    $shared = ['siteSettings' => [], 'navStages' => collect()];
                }
            }

            $view->with($shared);
        });
    }
}
