@extends('layouts.app')

@section('title', 'حسابي — ' . ($siteSettings['brand_full'] ?? ''))

@section('content')
    <section class="page-hero">
        <div class="wrap">
            <div class="flex between items-center wrap gap-3">
                <div>
                    <span class="eyebrow">حسابي</span>
                    <h1>أهلاً يا {{ auth()->user()->name }}</h1>
                    <p class="mb-0">{{ auth()->user()->grade_label }} · <span dir="ltr">{{ auth()->user()->phone }}</span></p>
                </div>
                <div class="flex gap-2 wrap">
                    @if (auth()->user()->grade_slug)
                        <a class="btn btn--primary btn--sm" href="{{ route('grade.show', auth()->user()->grade_slug) }}">صفحة صفي</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="inline-form">
                        @csrf
                        <button class="btn btn--ghost btn--sm" type="submit"><x-icon name="logout" style="width:15px;height:15px" /> خروج</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="wrap">
            @if (!$grade)
                <div class="empty">
                    <strong>صفك مش متسجل</strong>
                    اختار صفك من صفحة الحساب أو كلم المستر.
                </div>
            @else
                <div class="grid grid--3 mb-3">
                    <div class="kpi">
                        <div class="kpi__value">{{ $total }}</div>
                        <div class="kpi__label">إجمالي دروس {{ $grade->name }}</div>
                    </div>
                    <div class="kpi">
                        <div class="kpi__value">{{ $done }}</div>
                        <div class="kpi__label">دروس خلصتها</div>
                    </div>
                    <div class="kpi">
                        <div class="kpi__value">{{ $percent }}%</div>
                        <div class="kpi__label">نسبة التقدم</div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="flex between items-center mb-2">
                        <h3 class="mb-0">تقدمك في {{ $grade->name }}</h3>
                        <span class="muted" style="font-size:.82rem">{{ $done }} / {{ $total }}</span>
                    </div>
                    <div class="progress"><div class="progress__bar" data-progress="{{ $percent }}"></div></div>
                </div>

                @foreach ($grade->units as $unit)
                    <div class="unit-block">
                        <div class="unit-head">
                            <span class="unit-dot unit-dot--{{ $unit->color }}"></span>
                            <h2>{{ $unit->name }}</h2>
                        </div>
                        <div class="grid">
                            @foreach ($unit->lessons as $lesson)
                                <div class="lesson" style="align-items:center">
                                    <div>
                                        <span class="lesson__index">{{ str_pad($lesson->position, 2, '0', STR_PAD_LEFT) }}</span>
                                        <h3 class="lesson__title" style="margin:2px 0 4px">{{ $lesson->title }}</h3>
                                        <p class="lesson__desc mb-0">{{ $lesson->description }}</p>
                                    </div>
                                    <div class="flex gap-2 wrap items-center">
                                        @if ($completed->contains($lesson->id))
                                            <span class="done-flag"><x-icon name="check-circle" style="width:15px;height:15px" /> مكتمل</span>
                                        @endif
                                        @if ($lesson->video_url)
                                            <a class="btn btn--primary btn--sm" href="{{ $lesson->video_url }}" target="_blank" rel="noopener">شاهد</a>
                                        @endif
                                        <form method="POST" action="{{ route('student.lesson.toggle', $lesson) }}" class="inline-form">
                                            @csrf
                                            <button class="btn btn--ghost btn--sm" type="submit">
                                                {{ $completed->contains($lesson->id) ? 'إلغاء' : 'تم' }}
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </section>
@endsection
