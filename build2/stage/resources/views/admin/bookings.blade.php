@extends('layouts.admin')
@section('title', 'طلبات الحجز')
@section('heading', 'طلبات الحجز')

@section('content')
    <div class="panel">
        <div class="panel__head">
            <h2>الطلبات</h2>
            <div class="seg">
                @foreach (['all' => 'الكل', 'new' => 'جديد', 'contacted' => 'تم التواصل', 'done' => 'تم'] as $key => $label)
                    <a href="{{ route('admin.bookings.index', ['status' => $key]) }}" class="{{ $status === $key ? 'is-active' : '' }}">{{ $label }} ({{ $counts[$key] ?? 0 }})</a>
                @endforeach
            </div>
        </div>
        <div class="panel__body panel__body--flush">
            @if ($bookings->isEmpty())
                <div class="empty" style="border:0;border-radius:0">مفيش طلبات في القسم ده.</div>
            @else
                <div class="table-wrap">
                    <table class="table">
                        <thead><tr><th>الاسم</th><th>الموبايل</th><th>الصف</th><th>الميعاد المفضل</th><th>الحالة</th><th></th></tr></thead>
                        <tbody>
                        @foreach ($bookings as $booking)
                            <tr>
                                <td style="font-weight:600">{{ $booking->name }}</td>
                                <td dir="ltr">{{ $booking->phone }}</td>
                                <td class="muted">{{ $booking->grade_label }}</td>
                                <td class="muted">{{ $booking->preferred_time ?: '—' }}</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.bookings.update', $booking) }}" class="flex gap-1 items-center">
                                        @csrf @method('PUT')
                                        <select class="input" name="status" style="padding:4px 8px;font-size:.78rem" onchange="this.form.submit()">
                                            @foreach (['new' => 'جديد', 'contacted' => 'تم التواصل', 'done' => 'تم'] as $key => $label)
                                                <option value="{{ $key }}" @selected($booking->status === $key)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                                <td>
                                    <div class="flex gap-1">
                                        <a class="btn btn--wa btn--sm" href="https://wa.me/2{{ ltrim($booking->phone, '0') }}" target="_blank" rel="noopener"><x-icon name="whatsapp" /></a>
                                        <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}" data-confirm="هتحذف الطلب؟">
                                            @csrf @method('DELETE')
                                            <button class="btn btn--danger btn--sm" type="submit"><x-icon name="trash" /></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
