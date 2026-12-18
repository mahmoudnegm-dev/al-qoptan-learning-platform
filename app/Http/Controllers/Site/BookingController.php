<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:80'],
            'phone' => ['required', 'regex:/^01[0-9]{9}$/'],
            'grade_label' => ['required', 'string', 'max:60'],
            'preferred_time' => ['nullable', 'string', 'max:80'],
            'note' => ['nullable', 'string', 'max:500'],
        ], [], [
            'name' => 'الاسم',
            'phone' => 'رقم الموبايل',
            'grade_label' => 'الصف',
        ]);

        Booking::create($data);

        return redirect()->route('home', ['#booking' => null])
            ->with('status', 'تم استلام طلب الحجز يا '.$data['name'].' — المستر هيتواصل معاك على '.$data['phone'].' قريب.');
    }
}
