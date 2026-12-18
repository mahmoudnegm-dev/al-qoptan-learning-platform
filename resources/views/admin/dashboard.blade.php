@extends('layouts.admin')

@section('title', 'نظرة عامة')

@section('content')
    <div class="admin-top">
        <div>
            <h1>نظرة عامة</h1>
            <p class="mb-0 muted" style="font-size:.85rem">كل حاجة على المنصة بتتدار من هنا، من غير كود.</p>
        </div>
        <a class="btn btn--ghost btn--sm" href="{{ route('home') }}" target="_blank" rel="noopener"><x-icon name="eye" style="width:15px;height:15px" /> عرض الموقع</a>
    </div>

    <div class="kpis mb-3">
        <div class="kpi"><div class="kpi__value">{{ $counts['students'] }}</div><div class="kpi__label">طالب مسجل</div></div>
        <div class="kpi"><div class="kpi__value">{{ $counts['lessons'] }}</div><div class="kpi__label">درس</div></div>
        <div class="kpi"><div class="kpi__value">{{ $counts['videos'] }}</div><div class="kpi__label">فيديو</div></div>
        <div class="kpi"><div class="kpi__value">{{ $counts['bookings'] }}</div><div class="kpi__label">طلب حجز جديد</div></div>
    </div>

    @if ($missingLinks > 0 || $scheduleCount === 0 || $counts['testimonials'] > 0)
        <div class="panel">
            <h2>محتاج منك حاجة</h2>
            <ul style="margin:0;padding-inline-start:18px;font-size:.88rem;color:var(--ink-soft)">
                @if ($missingLinks > 0)
                    <li>{{ $missingLinks }} درس لسه من غير لينك فيديو شرح — <a class="accent" href="{{ route('admin.lessons.index') }}">ضيف اللينكات</a></li>
                @endif
                @if ($scheduleCount === 0)
                    <li>مفيش مواعيد مجموعات مضافة — <a class="accent" href="{{ route('admin.schedule.index') }}">ضيف المواعيد</a></li>
                @endif
                @if ($counts['testimonials'] > 0)
                    <li>{{ $counts['testimonials'] }} انطباع طالب مستني مراجعتك — <a class="accent" href="{{ route('admin.testimonials.index') }}">راجعهم</a></li>
                @endif
            </ul>
        </div>
    @endif

    <div class="grid grid--2">
        <div class="panel">
            <div class="flex between items-center mb-2">
                <h2 class="mb-0">آخر طلبات الحجز</h2>
                <a class="btn btn--ghost btn--sm" href="{{ route('admin.bookings.index') }}">الكل</a>
            </div>
            @if ($recentBookings->isEmpty())
                <div class="empty"><strong>مفيش طلبات لسه</strong>أول ما حد يحجز هيظهر هنا.</div>
            @else
                <div class="table-wrap">
                    <table class="data">
                        <thead><tr><th>الاسم</th><th>الموبايل</th><th>الصف</th><th>الحالة</th></tr></thead>
                        <tbody>
                        @foreach ($recentBookings as $booking)
                            <tr>
                                <td>{{ $booking->name }}</td>
                                <td dir="ltr">{{ $booking->phone }}</td>
                                <td>{{ $booking->grade_label }}</td>
                                <td><span class="tag {{ $booking->status === 'new' ? 'tag--new' : 'tag--off' }}">{{ ['new' => 'جديد', 'contacted' => 'تم التواصل', 'done' => 'تم' ][$booking->status] ?? $booking->status }}</span></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="panel">
            <div class="flex between items-center mb-2">
                <h2 class="mb-0">آراء مستنية المراجعة</h2>
                <a class="btn btn--ghost btn--sm" href="{{ route('admin.testimonials.index') }}">الكل</a>
            </div>
            @if ($pendingTestimonials->isEmpty())
                <div class="empty"><strong>مفيش حاجة مستنية</strong>كل الآراء اتراجعت.</div>
            @else
                <div class="stack-sm">
                    @foreach ($pendingTestimonials as $testimonial)
                        <div class="slot">
                            <span class="slot__title">{{ $testimonial->name }}</span>
                            <span class="slot__chip">{{ $testimonial->grade_label }}</span>
                            <p class="mb-0" style="font-size:.83rem;color:var(--ink-mute);flex:1 1 100%">{{ \Illuminate\Support\Str::limit($testimonial->body, 90) }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="panel">
        <h2>الصفوف</h2>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th>الصف</th><th>المرحلة</th><th>وحدات</th><th>دروس</th><th></th></tr></thead>
                <tbody>
                @foreach ($grades as $grade)
                    <tr>
                        <td>{{ $grade->name }}</td>
                        <td>{{ $grade->stage->name }}</td>
                        <td>{{ $grade->units_count }}</td>
                        <td>{{ $grade->units->sum(fn ($u) => $u->lessons->count()) }}</td>
                        <td class="actions"><a class="btn btn--ghost btn--sm" href="{{ route('admin.grades.edit', $grade) }}">تعديل</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
