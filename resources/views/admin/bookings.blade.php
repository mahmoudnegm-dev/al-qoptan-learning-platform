@extends('layouts.admin')
@section('title', 'طلبات الحجز')

@section('content')
    <div class="admin-top"><h1>طلبات الحجز</h1></div>

    <div class="panel">
        <div class="flex gap-2 wrap">
            @foreach (['all' => 'الكل', 'new' => 'جديد', 'contacted' => 'تم التواصل', 'done' => 'تم'] as $key => $label)
                <a class="btn btn--sm {{ $status === $key ? 'btn--primary' : 'btn--ghost' }}"
                   href="{{ route('admin.bookings.index', ['status' => $key]) }}">{{ $label }} ({{ $counts[$key] }})</a>
            @endforeach
        </div>
    </div>

    <div class="panel">
        @if ($bookings->isEmpty())
            <div class="empty"><strong>مفيش طلبات</strong>أول ما حد يحجز من الموقع هيظهر هنا.</div>
        @else
            <div class="table-wrap">
                <table class="data">
                    <thead>
                    <tr><th>الاسم</th><th>الموبايل</th><th>الصف</th><th>الميعاد المفضل</th><th>ملاحظات</th><th>الحالة</th><th></th></tr>
                    </thead>
                    <tbody>
                    @foreach ($bookings as $booking)
                        <tr>
                            <td>{{ $booking->name }}</td>
                            <td dir="ltr"><a class="accent" href="https://wa.me/2{{ ltrim($booking->phone, '0') }}" target="_blank" rel="noopener">{{ $booking->phone }}</a></td>
                            <td>{{ $booking->grade_label }}</td>
                            <td>{{ $booking->preferred_time ?: '—' }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($booking->note, 50) ?: '—' }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.bookings.update', $booking) }}">
                                    @csrf @method('PUT')
                                    <select class="input" name="status" onchange="this.form.submit()" style="padding:6px 8px;font-size:.78rem">
                                        @foreach (['new' => 'جديد', 'contacted' => 'تم التواصل', 'done' => 'تم'] as $value => $label)
                                            <option value="{{ $value }}" @selected($booking->status === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="actions">
                                <form class="inline-form" method="POST" action="{{ route('admin.bookings.destroy', $booking) }}" data-confirm="حذف الطلب؟">
                                    @csrf @method('DELETE')
                                    <button class="btn btn--danger btn--sm" type="submit">حذف</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
