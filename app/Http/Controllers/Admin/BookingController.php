<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'all');

        $query = Booking::latest();
        if (in_array($status, ['new', 'contacted', 'done'], true)) {
            $query->where('status', $status);
        }

        return view('admin.bookings', [
            'bookings' => $query->get(),
            'status' => $status,
            'counts' => [
                'all' => Booking::count(),
                'new' => Booking::where('status', 'new')->count(),
                'contacted' => Booking::where('status', 'contacted')->count(),
                'done' => Booking::where('status', 'done')->count(),
            ],
        ]);
    }

    public function update(Request $request, Booking $booking): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:new,contacted,done']]);
        $booking->update($data);

        return back()->with('status', 'حالة الطلب اتحدثت.');
    }

    public function destroy(Booking $booking): RedirectResponse
    {
        $booking->delete();

        return back()->with('status', 'الطلب اتحذف.');
    }
}
