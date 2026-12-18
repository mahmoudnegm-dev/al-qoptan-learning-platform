<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:80'],
            'grade_label' => ['required', 'string', 'max:60'],
            'body' => ['required', 'string', 'min:10', 'max:600'],
        ], [], [
            'name' => 'الاسم',
            'grade_label' => 'الصف',
            'body' => 'الانطباع',
        ]);

        Testimonial::create($data);

        return redirect()->route('home', ['#testimonials' => null])
            ->with('status', 'وصلنا انطباعك يا '.$data['name'].' — شكراً ليك ⚓');
    }
}
