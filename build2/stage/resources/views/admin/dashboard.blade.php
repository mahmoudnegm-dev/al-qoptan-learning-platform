@extends('layouts.admin')
@section('title', 'نظرة عامة')
@section('heading', 'نظرة عامة')

@section('content')
    <div class="grid grid--4">
        <div class="kpi"><span class="kpi__icon"><x-icon name="users" /></span><div class="kpi__value">{{ $counts['students'] }}</div><div class="kpi__label">طالب مسجل</div></div>
        <div class="kpi"><span class="kpi__icon"><x-icon name="book" /></span><div class="kpi__value">{{ $counts['lessons'] }}</div><div class="kpi__label">درس</div></div>
        <div class="kpi"><span class="kpi__icon"><x-icon name="video" /></span><div class="kpi__value">{{ $counts['videos'] }}</div><div class="kpi__label">فيديو</div></div>
        <div class="kpi"><span class="kpi__icon"><x-icon name="calendar" /></span><div class="kpi__value">{{ $counts['bookings'] }}</div><div class="kpi__label">طلب حجز جديد</div></div>
    </div>

    <div class="grid grid--2" style="align-items:start">
        <div class="panel">
            <div class="panel__head"><h2>محتاج تصرّف</h2></div>
            <div class="panel__body" style="display:grid;gap:10px">
                <a class="lesson-row" href="{{ route('admin.enrollments.index') }}" style="grid-template-columns:1fr auto">
                    <div><p class="lesson-row__title">طلبات اشتراك قيد المراجعة</p><div class="lesson-row__meta"><span>أكد الدفع وفعّل الوصول</span></div></div>
                    <span class="chip {{ $counts['pendingEnrollments'] ? 'chip--gold' : '' }}">{{ $counts['pendingEnrollments'] }}</span>
                </a>
                <a class="lesson-row" href="{{ route('admin.submissions.index') }}" style="grid-template-columns:1fr auto">
                    <div><p class="lesson-row__title">واجبات محتاجة تصحيح</p><div class="lesson-row__meta"><span>حط الدرجة والملاحظات</span></div></div>
                    <span class="chip {{ $counts['ungraded'] ? 'chip--gold' : '' }}">{{ $counts['ungraded'] }}</span>
                </a>
                <a class="lesson-row" href="{{ route('admin.reviews.index') }}" style="grid-template-columns:1fr auto">
                    <div><p class="lesson-row__title">تقييمات مواد قيد المراجعة</p><div class="lesson-row__meta"><span>انشر أو اخفي</span></div></div>
                    <span class="chip">{{ $counts['reviews'] }}</span>
                </a>
                <a class="lesson-row" href="{{ route('admin.reset-requests.index') }}" style="grid-template-columns:1fr auto">
                    <div><p class="lesson-row__title">طلبات استعادة باسورد</p><div class="lesson-row__meta"><span>حدد باسورد جديد وكلّم الطالب</span></div></div>
                    <span class="chip {{ $counts['resetRequests'] ? 'chip--rose' : '' }}">{{ $counts['resetRequests'] }}</span>
                </a>
                <a class="lesson-row" href="{{ route('admin.testimonials.index') }}" style="grid-template-columns:1fr auto">
                    <div><p class="lesson-row__title">آراء طلبة محتاجة موافقة</p></div>
                    <span class="chip">{{ $counts['testimonials'] }}</span>
                </a>
            </div>
        </div>

        <div class="panel">
            <div class="panel__head"><h2>حالة المحتوى</h2></div>
            <div class="panel__body" style="display:grid;gap:14px">
                <div>
                    <div class="flex between items-center mb-2">
                        <span class="small">دروس عليها فيديو شرح</span>
                        <strong class="small">{{ $counts['lessons'] - $missingLinks }} من {{ $counts['lessons'] }}</strong>
                    </div>
                    <div class="progress"><div class="progress__bar" data-progress="{{ $counts['lessons'] ? round(($counts['lessons'] - $missingLinks) / $counts['lessons'] * 100) : 0 }}"></div></div>
                    @if ($missingLinks)
                        <p class="tiny muted mt-2 mb-0">{{ $missingLinks }} درس لسه من غير فيديو — ضيفه من <a href="{{ route('admin.lessons.index') }}" style="color:var(--primary)">الدروس</a>.</p>
                    @endif
                </div>
                <div class="flex between items-center">
                    <span class="small muted">الباقات المنشورة</span><strong class="small">{{ $packages }}</strong>
                </div>
                <div class="flex between items-center">
                    <span class="small muted">مواعيد المجموعات</span><strong class="small">{{ $scheduleCount }}</strong>
                </div>
                <div class="flex between items-center">
                    <span class="small muted">لوحة الشرف</span><strong class="small">{{ $honor }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="panel">
        <div class="panel__head"><h2>الصفوف على المنصة</h2><a class="link-arrow" href="{{ route('admin.grades.index') }}">إدارة <x-icon name="arrow-left" /></a></div>
        <div class="panel__body panel__body--flush">
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>الصف</th><th>المرحلة</th><th>الوحدات</th><th>الطلاب</th><th></th></tr></thead>
                    <tbody>
                    @foreach ($grades as $grade)
                        <tr>
                            <td style="font-weight:600">{{ $grade->name }}</td>
                            <td class="muted">{{ $grade->stage?->name }}</td>
                            <td>{{ $grade->units_count }}</td>
                            <td>{{ $grade->studentsCount() }}</td>
                            <td><a class="btn btn--ghost btn--sm" href="{{ route('admin.grades.edit', $grade) }}">تعديل</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="grid grid--2" style="align-items:start">
        <div class="panel">
            <div class="panel__head"><h2>آخر طلبات الحجز</h2><a class="link-arrow" href="{{ route('admin.bookings.index') }}">الكل</a></div>
            <div class="panel__body" style="display:grid;gap:8px">
                @forelse ($recentBookings as $booking)
                    <div class="lesson-row" style="grid-template-columns:1fr auto">
                        <div><p class="lesson-row__title">{{ $booking->name }}</p><div class="lesson-row__meta"><span dir="ltr">{{ $booking->phone }}</span><span>{{ $booking->grade_label }}</span></div></div>
                        <span class="chip">{{ ['new' => 'جديد', 'contacted' => 'تم التواصل', 'done' => 'تم'][$booking->status] ?? $booking->status }}</span>
                    </div>
                @empty
                    <div class="empty" style="padding:20px">مفيش طلبات حجز.</div>
                @endforelse
            </div>
        </div>
        <div class="panel">
            <div class="panel__head"><h2>آخر آراء الطلبة</h2></div>
            <div class="panel__body" style="display:grid;gap:8px">
                @forelse ($pendingTestimonials as $testimonial)
                    <div style="padding:10px;border:1px solid var(--line);border-radius:12px">
                        <div class="flex between items-center"><strong class="small">{{ $testimonial->name }}</strong><span class="chip chip--gold">قيد المراجعة</span></div>
                        <p class="tiny muted mt-1 mb-0">{{ \Illuminate\Support\Str::limit($testimonial->body, 90) }}</p>
                    </div>
                @empty
                    <div class="empty" style="padding:20px">مفيش آراء قيد المراجعة.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
