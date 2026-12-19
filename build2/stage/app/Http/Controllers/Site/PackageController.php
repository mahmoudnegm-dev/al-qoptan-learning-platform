<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function index(): View
    {
        return view('site.packages', [
            'packages' => Package::active()->orderBy('position')->get(),
        ]);
    }

    public function show(Package $package): View
    {
        return view('site.package', [
            'package' => $package,
            'others' => Package::active()->where('id', '!=', $package->id)->orderBy('position')->get(),
            'myEnrollment' => auth()->check()
                ? $package->enrollments()->where('user_id', auth()->id())->latest()->first()
                : null,
        ]);
    }
}
